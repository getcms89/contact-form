<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI\Http;

use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\Cms\Shared\Error\UserFacingError;
use Cms89\ContactForm\Application\ReceiveMessage;
use Cms89\ContactForm\UI\ContactFormView;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\Routing\Attribute\Route;

final class PublicContactController extends AbstractController
{
    #[Route('/forms/contact', name: 'contact_form', methods: ['GET', 'POST'])]
    public function contact(
        Request $request,
        PluginManager $plugins,
        ContactFormView $forms,
        ReceiveMessage $receive,
        #[Target('cms89_contact.limiter')] RateLimiterFactoryInterface $limiter,
    ): Response {
        if (!$plugins->isEnabled('contact-form')) {
            throw $this->createNotFoundException();
        }
        $settings = $plugins->settings('contact-form');
        $form = $forms->form();
        if ($request->isMethod('POST') && $form->isDisabled()) {
            throw new MethodNotAllowedHttpException(['GET'], 'Messages cannot be sent from theme previews.');
        }
        $form->handleRequest($request);
        $status = Response::HTTP_OK;
        $headers = ['Cache-Control' => 'private, no-store'];
        if ($form->isSubmitted()) {
            $status = Response::HTTP_UNPROCESSABLE_ENTITY;
            if ($form->isValid()) {
                $limit = $limiter->create($request->getClientIp() ?? 'unknown')->consume();
                if (!$limit->isAccepted()) {
                    $status = Response::HTTP_TOO_MANY_REQUESTS;
                    $headers['Retry-After'] = (string) max(1, $limit->getRetryAfter()->getTimestamp() - time());
                    $form->addError(new FormError('Please wait a little before sending another message.'));
                } else {
                    $data = $form->getData();
                    try {
                        if ('' === trim($data->website)) {
                            $receive($data->name, $data->email, $data->message);
                        }
                        $this->addFlash('success', $settings['successMessage']);

                        return $this->redirectToRoute('contact_form', status: Response::HTTP_SEE_OTHER);
                    } catch (UserFacingError $error) {
                        $form->addError(new FormError($error->getMessage()));
                    }
                }
            }
        }

        return $this->render('@Cms89ContactForm/contact.html.twig', [
            'settings' => $settings, 'contact_form' => $form->createView(), 'preview' => $form->isDisabled(),
        ], new Response(status: $status, headers: $headers));
    }
}
