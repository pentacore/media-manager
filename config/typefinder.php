<?php

declare(strict_types=1);

/*
 * Merged over the package defaults (vendor/pentacore/laravel-typefinder
 * config/typefinder.php); set only what differs here.
 */
return [
    // resources/js/typefinder is committed so `typefinder:generate --check`
    // can gate drift (tests/Feature/GeneratedTypesTest.php). Without this the
    // generator re-adds the folder to .gitignore on every run.
    'gitignore_generated' => false,
    // ToolGroup lives with the chat routing it drives, outside App\Enums.
    'enums' => [
        'paths' => [app_path('Enums'), app_path('Ai/Routing')],
    ],
    // Enabled only for SharedPageProps (resources/js/types/global.d.ts types
    // usePage() with it). No action carries #[TypefinderPage], so PageProps
    // stays empty.
    'inertia' => [
        'enabled' => true,
        'paths' => [app_path('Http/Controllers')],
    ],
    // Echo payload types (broadcasting.d.ts) from each ShouldBroadcast
    // event's broadcastWith() PHPDoc @return array{…} shape.
    'broadcasting' => [
        'enabled' => true,
        'paths' => [app_path('Events')],
    ],
];
