<?php

namespace Wexample\SymfonyBehavior;

use Wexample\SymfonyHelpers\Class\AbstractBundle;

/**
 * Trees of decision in a Symfony application (php-behavior): the catalogs an
 * application's trees are made of, each by its name, described to the editor
 * that draws them (symfony-behavior-ds), and a form's field holding a tree,
 * checked against its catalog when sent. What a tree answers is read where it
 * is evaluated (wexample-behavior, in Python).
 */
class WexampleSymfonyBehaviorBundle extends AbstractBundle
{
}
