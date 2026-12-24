<?php

namespace Wexample\SymfonyBehavior\Interface;

use Wexample\PhpBehavior\Class\BehaviorCatalog;

/**
 * What an application's trees of one kind are made of, by name — the trees
 * deciding a trigger's entry, say —: the catalog a tree is checked against
 * (php-behavior), the same described to the editor drawing it, and a tree
 * sent put as it is kept. A service implementing it is found by its name
 * (BehaviorCatalogRegistry), whichever bundle ships it.
 */
interface BehaviorCatalogProviderInterface
{
    public const string TAG = 'wexample.behavior.catalog_provider';

    /** What a field, a page, names it by: `trading_entry`. */
    public static function getName(): string;

    /** Its leaf types and its named trees, as a tree is checked against them. */
    public function getCatalog(): BehaviorCatalog;

    /**
     * Its leaf types as the editor offers them, in the reader's language
     * (BehaviorCatalogDescription): what each is called and is for, the group
     * it is listed in, the fields its settings are set by — a form's
     * definition (symfony-forms) —, the settings a new one starts with,
     * whether it is offered (`offered`, true unless said: a type kept for the
     * trees holding it, never added again); and the names of its trees.
     *
     * @return array{leaves: list<array{type: string, label: string, help?: string, group?: string, fields: list<array<string, mixed>>, settings: array<string, mixed>, offered?: bool}>, trees: list<string>}
     */
    public function describe(): array;

    /**
     * A tree sent, checked already, as it is kept: its settings each in its
     * kind — a form sends text —, complete.
     *
     * @param array<string, mixed> $tree
     *
     * @return array<string, mixed>
     */
    public function normalize(array $tree): array;
}
