<?php

/*
|--------------------------------------------------------------------------
| Architecture suite (S0-T06 FR-03)
|--------------------------------------------------------------------------
|
| Encodes the approved Stage 0 layer rules from docs/architecture/overview.md §4.1
| and docs/development/repository-conventions.md §3:
|
| - Models, States, Enums, Observers and Domain services never read the current
|   Filament panel (SPEC L71), including the presentation-only PanelContext.
| - Lower layers never depend on Filament.
| - Dependency direction is inward: UI → Actions → Domain → Models.
|
| Each rule is declared once per namespace. With pestphp/pest 4.7.8 an expectation
| whose subject is an array containing a namespace without classes (for example
| App\States today) passes vacuously for every namespace in that array, so arrays
| of subjects are never used here. Rules select whole namespaces, so classes added
| later by any issue are covered automatically. "Resources call actions" cannot be
| encoded until the base resources exist (S1-T05); that issue extends this suite.
| No exception is authorized.
|
*/

use App\Models\User;
use Symfony\Component\Finder\Finder;

const S0T06_PANEL_READERS = [
    'Filament\Facades\Filament',
    'filament',
    'App\Filament\Support\PanelContext',
];

$layerRules = [
    'App\Models' => ['App\Actions', 'App\Domain', 'App\Http', 'App\Filament'],
    'App\States' => ['App\Actions', 'App\Domain', 'App\Http', 'App\Filament'],
    'App\Enums' => ['App\Actions', 'App\Domain', 'App\Http', 'App\Filament'],
    'App\Observers' => ['App\Actions', 'App\Domain', 'App\Http', 'App\Filament'],
    'App\Domain' => ['App\Actions', 'App\Http', 'App\Filament'],
    'App\Actions' => ['App\Http', 'App\Filament'],
];

foreach (['App\Models', 'App\States', 'App\Enums', 'App\Observers', 'App\Domain'] as $namespace) {
    arch("{$namespace} never reads the current Filament panel")
        ->expect($namespace)
        ->not->toUse(S0T06_PANEL_READERS);
}

foreach (array_keys($layerRules) as $namespace) {
    arch("{$namespace} never depends on Filament")
        ->expect($namespace)
        ->not->toUse(['Filament', 'App\Filament']);
}

foreach ($layerRules as $namespace => $outerLayers) {
    arch("{$namespace} depends only inward")
        ->expect($namespace)
        ->not->toUse($outerLayers);
}

test('the architecture rules select the existing application classes', function (): void {
    $layers = ['Actions', 'Domain', 'Models', 'States', 'Enums', 'Observers'];
    $classes = [];

    $files = Finder::create()->files()->name('*.php')->in(array_map(fn (string $layer): string => app_path($layer), $layers));

    foreach ($files as $file) {
        $relativePath = substr($file->getPathname(), strlen(app_path()) + 1);
        $classes[] = 'App\\'.str_replace(['/', '.php'], ['\\', ''], $relativePath);
    }

    // The selection is not empty: the accepted User model is subject to the model-layer rules.
    expect($classes)->toContain(User::class);

    // Every class in a governed layer autoloads from the namespace the rules select.
    foreach ($classes as $class) {
        expect(class_exists($class) || interface_exists($class) || trait_exists($class) || enum_exists($class))
            ->toBeTrue("{$class} must autoload from its layer namespace");
    }
});
