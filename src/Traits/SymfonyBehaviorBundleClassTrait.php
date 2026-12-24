<?php

namespace Wexample\SymfonyBehavior\Traits;

use Wexample\SymfonyBehavior\WexampleSymfonyBehaviorBundle;
use Wexample\SymfonyHelpers\Traits\BundleClassTrait;

trait SymfonyBehaviorBundleClassTrait
{
    use BundleClassTrait;

    public static function getBundleClassName(): string
    {
        return WexampleSymfonyBehaviorBundle::class;
    }
}
