<?php

namespace Wexample\SymfonyVersionsDs;

use Wexample\SymfonyHelpers\Class\AbstractBundle;
use Wexample\SymfonyHelpers\Helper\BundleHelper;
use Wexample\SymfonyHelpers\Interface\LoaderBundleInterface;

/**
 * The screens of symfony-versions: the field picking a version and its menu
 * (`version-field`, its props by `version_field()`), the actions behind it
 * (AbstractVersionController), its lineage's versions read by a template
 * (VersionExtension).
 */
class WexampleSymfonyVersionsDsBundle extends AbstractBundle implements LoaderBundleInterface
{
    public static function getLoaderFrontPaths(): array
    {
        return [
            BundleHelper::getBundleCssAlias(static::class) => __DIR__.'/../assets/',
        ];
    }
}
