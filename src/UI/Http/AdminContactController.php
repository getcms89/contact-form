<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI\Http;

use Cms89\Cms\Plugins\Contracts\PluginConflict;
use Cms89\Cms\Plugins\Contracts\PluginListContext;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\Cms\Shared\Error\UserFacingError;
use Cms89\ContactForm\Domain\SubmissionRepository;
use Cms89\ContactForm\UI\Form\ContactSettingsInput;
use Cms89\ContactForm\UI\Form\ContactSettingsType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class AdminContactController extends AbstractController
{
    #[Route('/admin/plugins/contact-form', name: 'admin_contact_form', methods: ['GET', 'POST'])]
    public function settings(
        Request $request,
        PluginManager $plugins,
        SubmissionRepository $submissions,
        ?PluginListContext $list = null,
    ): Response {
        $context = $list?->parameters() ?? [];
        $plugin = $plugins->get('contact-form');
        $data = new ContactSettingsInput(...$plugin->settings);
        $form = $this->createForm(ContactSettingsType::class, $data, ['version' => $plugin->version]);
        $form->handleRequest($request);
        $status = Response::HTTP_OK;
        if ($form->isSubmitted()) {
            $status = Response::HTTP_UNPROCESSABLE_ENTITY;
            if ($form->isValid()) {
                try {
                    $plugins->configure('contact-form', (int) $form->get('version')->getData(), $data->toArray());
                    $this->addFlash('success', 'Contact form settings saved.');

                    return $this->redirectToRoute('admin_contact_form', $context, Response::HTTP_SEE_OTHER);
                } catch (PluginConflict $error) {
                    $status = Response::HTTP_CONFLICT;
                    $form->addError(new FormError($error->getMessage()));
                } catch (UserFacingError $error) {
                    $form->addError(new FormError($error->getMessage()));
                }
            }
        }

        return $this->render('@Cms89ContactForm/admin/settings.html.twig', [
            'plugin' => $plugin, 'settings_form' => $form->createView(), 'submission_count' => $submissions->count(),
            'plugin_context' => $context,
        ], new Response(status: $status, headers: ['Cache-Control' => 'private, no-store']));
    }

    #[Route('/admin/plugins/contact-form/inbox', name: 'admin_contact_form_inbox', methods: ['GET'])]
    public function inbox(
        SubmissionRepository $submissions,
        PluginManager $plugins,
        #[MapQueryString] InboxQuery $query = new InboxQuery(),
        ?PluginListContext $list = null,
    ): Response {
        $context = $list?->parameters() ?? [];
        $counts = ['all' => $submissions->count(), 'unread' => $submissions->count(unreadOnly: true)];
        $total = $counts[$query->status];
        $pages = max(1, (int) ceil($total / 20));
        $items = $submissions->latest(($query->page - 1) * 20, 20, unreadOnly: 'unread' === $query->status);
        if ($query->page > 1 && [] === $items) {
            $fallback = new InboxQuery(min($pages, $query->page - 1), $query->status);

            return $this->redirectToRoute('admin_contact_form_inbox', [...$context, ...$fallback->parameters()]);
        }

        return $this->render('@Cms89ContactForm/admin/inbox.html.twig', [
            'plugin' => $plugins->get('contact-form'), 'submissions' => $items,
            'total' => $total, 'page' => $query->page, 'pages' => $pages,
            'counts' => $counts, 'selected_status' => $query->status,
            'plugin_context' => $context, 'inbox_context' => $query->parameters(),
        ], new Response(headers: ['Cache-Control' => 'private, no-store']));
    }

    #[Route('/admin/plugins/contact-form/inbox/{id}', name: 'admin_contact_form_message', methods: ['GET'], requirements: ['id' => '[a-f0-9]{32}'])]
    public function message(
        string $id,
        SubmissionRepository $submissions,
        #[MapQueryString] InboxQuery $query = new InboxQuery(),
        ?PluginListContext $list = null,
    ): Response {
        return $this->render('@Cms89ContactForm/admin/message.html.twig', [
            'submission' => $submissions->find($id) ?? throw $this->createNotFoundException(),
            'message_context' => [...($list?->parameters() ?? []), ...$query->parameters()],
        ], new Response(headers: ['Cache-Control' => 'private, no-store']));
    }

    #[Route('/admin/plugins/contact-form/inbox/{id}/read', name: 'admin_contact_form_read', methods: ['POST'], requirements: ['id' => '[a-f0-9]{32}'])]
    public function markRead(
        string $id,
        Request $request,
        SubmissionRepository $submissions,
        #[MapQueryString] InboxQuery $query = new InboxQuery(),
        ?PluginListContext $list = null,
    ): Response {
        if (!$this->isCsrfTokenValid('contact_read_'.$id, $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Reload the message and try again.');
        }
        $submission = $submissions->find($id) ?? throw $this->createNotFoundException();
        $submission->markRead();
        $submissions->save($submission);

        return $this->redirectToRoute('admin_contact_form_message', ['id' => $id, ...($list?->parameters() ?? []), ...$query->parameters()], Response::HTTP_SEE_OTHER);
    }
}
