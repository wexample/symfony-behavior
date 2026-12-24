## What it is

Trees of decision (php-behavior) in a Symfony application: the catalogs its trees are made of, each by name, described to the editor drawing them (symfony-behavior-ds), and a form's field holding a tree, checked when sent.

## A catalog

A service implementing `BehaviorCatalogProviderInterface`, autoconfigured (tag `wexample.behavior.catalog_provider`) and found by its name (`BehaviorCatalogRegistry::get()`), whichever bundle ships it:

| Method | What it gives |
|---|---|
| `getName()` | What a field or a page names it by: `trading_entry` |
| `getCatalog()` | Its leaf types and named trees (php-behavior's `BehaviorCatalog`): what a tree is checked against |
| `describe()` | The same as the editor offers it, in the reader's language: each leaf type's `label`, `help`, `group`, `fields` (a symfony-forms definition, each field's `value` its default), the `settings` a new leaf starts with, `offered` (false: kept for the trees holding it, never added again); the names of its trees |
| `normalize()` | A tree sent, checked already, as it is kept: each setting in its kind — a form sends text —, complete |

## The route

`behavior_catalog` — `GET /_behavior/catalog?name=…`, exposed to the front's router, for a signed-in reader —: a catalog's description, what the editor reads.

## The field

`BehaviorTreeInputType`, its option `catalog` the catalog's name: the tree's JSON as a text, drawn by symfony-behavior-ds's `behavior-tree-input` where the page maps its variant (`behavior_tree`). Its data is the tree decoded — none for an empty field. Sent, it is checked against its catalog: each issue a violation on the field, saying where in the tree it stands.

What keeps it normalizes it first:

```php
$tree = $registry->get($name)->normalize($form->get('entry_tree')->getData());
```
