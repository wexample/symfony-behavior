<?php

namespace Wexample\SymfonyBehavior\Service;

use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Wexample\SymfonyBehavior\Interface\BehaviorCatalogProviderInterface;

/**
 * The catalogs an application's trees are made of, by name.
 */
final readonly class BehaviorCatalogRegistry
{
    /** @var array<string, BehaviorCatalogProviderInterface> */
    private array $providers;

    /** @param iterable<BehaviorCatalogProviderInterface> $providers */
    public function __construct(
        #[AutowireIterator(BehaviorCatalogProviderInterface::TAG)]
        iterable $providers,
    ) {
        $byName = [];

        foreach ($providers as $provider) {
            $byName[$provider::getName()] = $provider;
        }

        $this->providers = $byName;
    }

    public function has(string $name): bool
    {
        return isset($this->providers[$name]);
    }

    public function get(string $name): BehaviorCatalogProviderInterface
    {
        return $this->providers[$name] ?? throw new \InvalidArgumentException(sprintf('No behavior catalog « %s ».', $name));
    }
}
