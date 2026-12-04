<?php

declare(strict_types=1);

use Pentacore\Typefinder\Rector\SyncSharedPropsShapeRector;
use Pentacore\Typefinder\Rector\TypefinderSetList;
use Rector\CodingStyle\Rector\Use_\SeparateMultiUseImportsRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector;
use Rector\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;
use RectorLaravel\Rector\Class_\RemoveDefaultAuthorizeTrueFromFormRequestRector;
use RectorLaravel\Rector\StaticCall\RouteActionCallableRector;
use RectorLaravel\Set\LaravelSetList;

// Rector refuses a container cache directory that does not exist yet.
$containerCacheDirectory = __DIR__.'/storage/framework/cache/rector-container';
if (! is_dir($containerCacheDirectory)) {
    mkdir($containerCacheDirectory, 0777, true);
}

return RectorConfig::configure()
    ->withPhpSets()
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
        typeDeclarationDocblocks: true,
        privatization: true,
        carbon: true,
        rectorPreset: true,
        phpunitCodeQuality: true,
    )
    ->withComposerBased(phpunit: true, laravel: true)
    ->withImportNames()
    ->withAttributesSets()
    ->withSets(
        [
            LaravelSetList::LARAVEL_CODE_QUALITY,
            LaravelSetList::LARAVEL_COLLECTION,
            LaravelSetList::LARAVEL_IF_HELPERS,
            //            LaravelSetList::LARAVEL_STATIC_TO_INJECTION,
            LaravelSetList::LARAVEL_TYPE_DECLARATIONS,
            LaravelSetList::LARAVEL_TESTING,
            LaravelSetList::LARAVEL_FACTORIES,
            LaravelSetList::LARAVEL_ARRAYACCESS_TO_METHOD_CALL,
            LaravelSetList::LARAVEL_ARRAY_STR_FUNCTION_TO_STATIC_CALL,
            TypefinderSetList::TYPEFINDER,
        ]
    )
    // Only the shared-props rule from Typefinder's INERTIA set: pages are not
    // tagged with #[TypefinderPage] (ROADMAP "Typed Inertia pages" is Not
    // planned), so AddTypefinderPageRector stays out.
    ->withRules([
        SyncSharedPropsShapeRector::class,
    ])
    ->withConfiguredRule(
        RouteActionCallableRector::class,
        [
            'NAMESPACES' => ['App\\Http\\Controllers\\'],
        ]
    )
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/public',
        __DIR__.'/resources',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    // On the bind mount, not the container's /tmp: a run as root (sail exec)
    // left root-owned cache files there that the sail user cannot overwrite.
    // That covers Rector's internal PHPStan container cache too, which
    // otherwise lands in /tmp/cache.
    ->withCache(
        cacheDirectory: __DIR__.'/storage/framework/cache/rector',
        containerCacheDirectory: $containerCacheDirectory,
    )
    ->withSkipPath(__DIR__.'/bootstrap/cache')
    ->withSkip([
        // It strips any authorize() that ends in `return true`, including
        // ones that abort(404) first so a foreign record answers 404 before
        // validation (chat templates, server checks), silently dropping the
        // ownership check.
        RemoveDefaultAuthorizeTrueFromFormRequestRector::class,
        // Laravel's event auto-discovery binds a Listener::handle() to an
        // event solely from that parameter's type hint (these classes are
        // never registered in a provider). Stripping an apparently-unused
        // one silently unbinds the listener instead of just tidying dead code.
        RemoveUnusedPublicMethodParameterRector::class => [
            __DIR__.'/app/Listeners',
        ],
        // A promoted property has no default, so a job queued before a new
        // constructor field existed unserializes with it uninitialized and
        // throws on first read. The field stays a declared nullable property
        // with a default (see .ai/rules/jobs.md), which both rules would undo.
        ClassPropertyAssignToConstructorPromotionRector::class => [
            __DIR__.'/app/Jobs/ClearSeerrRequests.php',
        ],
        RemoveDefaultValueFromAssignedPropertyRector::class => [
            __DIR__.'/app/Jobs/ClearSeerrRequests.php',
        ],
        // A data migration that can't be undone keeps an empty down() whose
        // docblock says why; Rector 2.9 removes documented empty methods too.
        RemoveEmptyClassMethodRector::class => [
            __DIR__.'/database/migrations',
        ],
        // Splitting a grouped trait `use` drops its `insteadof` block, which
        // structured sub-agents need to resolve the stream() collision with Promptable.
        SeparateMultiUseImportsRector::class => [
            __DIR__.'/app/Ai/Agents',
        ],
    ]);
