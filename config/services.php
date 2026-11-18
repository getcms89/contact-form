<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $container->services()->defaults()->autowire()->autoconfigure()
        ->load('Cms89\\ContactForm\\', '../src/')
        ->exclude(['../src/Cms89ContactFormBundle.php', '../src/Domain/', '../src/UI/Form/*Input.php', '../src/UI/Http/*Query.php']);
};
