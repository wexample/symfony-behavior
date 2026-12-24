<?php

namespace Wexample\SymfonyBehavior\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Wexample\SymfonyBehavior\Interface\BehaviorCatalogProviderInterface;
use Wexample\SymfonyHelpers\DependencyInjection\AbstractWexampleSymfonyExtension;

class WexampleSymfonyBehaviorExtension extends AbstractWexampleSymfonyExtension
{
    public function load(
        array $configs,
        ContainerBuilder $container
    ): void {
        $this->loadConfig(
            __DIR__,
            $container
        );

        // A service providing a catalog, whichever bundle ships it: found by
        // the registry under the catalog's name.
        $container
            ->registerForAutoconfiguration(BehaviorCatalogProviderInterface::class)
            ->addTag(BehaviorCatalogProviderInterface::TAG);
    }
}
