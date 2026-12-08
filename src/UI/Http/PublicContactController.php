<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI\Http;

use Cms89\Cms\Content\Contracts\BlockPage;
use Cms89\Cms\Content\Contracts\BlockPages;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\Cms\Shared\Error\UserFacingError;
use Cms89\ContactForm\Application\ReceiveMessage;
use Cms89\ContactForm\UI\ContactBlockRenderer;
use Cms89\ContactForm\UI\ContactFormView;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\Routing\Attribute\Route;

/** Messages are sent from the page holding the form, and the visitor returns to that page. */
final class PublicContactController extends AbstractController
{
    /** After blog posts at /{blog}/{slug}, so a post can be called contact, and before pages at /{slug}. */
    #[Route('/{pageSlug}/contact', name: 'contact_form', requirements: ['pageSlug' => BlockPage::SLUG], methods: ['GET', 'POST'], priority: -95)]
    public function send(
        string $pageSlug,
        Request $request,
        PluginManager $plugins,
        BlockPages $pages,
        ContactFormView $forms,
        ContactBlockRenderer $block,
        ReceiveMessage $receive,
        #[Target('cms89_contact.limiter')] RateLimiterFactoryInterface $limiter,
    ): Response {
        $mount = $plugins->isEnabled('contact-form') ? $pages->mount($pageSlug, ContactBlockRenderer::NAME) : null;
        if (null === $mount) {
            throw $this->createNotFoundException();
        }
        if (!$request->isMethod('POST')) {
            // This address only shows after a message needed fixing: opening it again leads back to the page.
            return $this->redirect($mount->url.'#contact-form');
        }
        $form = $forms->form($pageSlug);
        if ($form->isDisabled()) {
            throw $this->createNotFoundException('Messages cannot be sent from theme previews.');
        }
        $form->handleRequest($request);
        $status = Response::HTTP_UNPROCESSABLE_ENTITY;
        $headers = ['Cache-Control' => 'private, no-store'];
        if ($form->isSubmitted() && $form->isValid()) {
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
                    $this->addFlash('contact-form', $plugins->settings('contact-form')['successMessage']);

                    return $this->redirect($mount->url.'#contact-form', Response::HTTP_SEE_OTHER);
                } catch (UserFacingError $error) {
                    $form->addError(new FormError($error->getMessage()));
                }
            }
        }
        // Show the page again, with the visitor's message and what to fix in place of its form.
        $view = $pages->presentPage($mount, $block->view($form));

        return $this->render($view->template, $view->parameters, new Response(status: $status, headers: $headers));
    }
}
