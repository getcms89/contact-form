# CMS89 Contact form 1.0.0

A standalone Composer/Symfony bundle and the first CMS89 plugin API 3 example.

Enable it in Plugins, then configure its shared form text. Type /contact in the
editor to insert its block, or link directly to /forms/contact. Messages are saved in
the administrator-only inbox. No SMTP provider is needed and no messages are
emailed. Signed-in users see their account username and email prefilled and locked;
submitted replacements for those fields are ignored on the server. Guests supply
their own contact details. The form records only the name, email address, message and
received time; the rate limiter uses an IP key without recording IPs in the inbox.

The public form uses Symfony Form/Validator/CSRF, a honeypot, and five accepted
submissions per IP in fifteen minutes. Preview forms are inert. Public routes
return 404 while disabled. Settings and the inbox remain available to admins, and
existing blocks remain stored when the plugin is disabled. Re-enabling restores
the form with its prior settings. Plugin package registration and Doctrine mapping
remain installed; activation is a runtime feature switch.

## Package integration

Install through Composer, allowing Symfony Flex to register
Cms89\ContactForm\Cms89ContactFormBundle. Implement the CMS89 PluginBundle marker
and provide config/routes.php; the host imports those attribute routes automatically.
Run the application's Doctrine migrations before enabling.
The bundle registers its own services, ORM XML mapping, Twig templates, and rate
limiter. Schema changes belong in reviewed deployment migrations.

The block validator, renderer and editor catalog implement public CMS89 contracts.
Forms use shared theme tokens and semantic CSS classes, so theme styling applies.
The bundle owns plugin_contact_submissions; disabling it does not remove tables.

This package depends on the host CMS89 plugin API, Content, Identity and Theme contracts. Those
contracts currently live in the CMS repository; a separate SDK package can be
published when their API is ready for independent releases.

The public endpoint uses /forms/contact so an editable page can keep the /contact address.

## About this repository

This plugin is part of [CMS89](https://github.com/getcms89/cms89), free software under the GNU General Public License v3.0 or later. It is developed in the CMS89 monorepo, in `packages/contact-form`; this repository is a read-only copy for Composer, so send issues and pull requests to the monorepo.
