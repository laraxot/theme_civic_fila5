<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/**
 * Source-level design token contract: browser axe/keyboard testing is separate.
 *
 * The controls below are used by the account profile and other Civic forms.
 * The semantic label for a checkbox belongs to the caller, not the input.
 */
test('primary action uses the Civic palette, visible keyboard focus and a 44px target', function (): void {
    $source = file_get_contents(dirname(__DIR__, 2).'/resources/views/components/primary-button.blade.php');

    expect($source)->toContain('bg-primary-600')
        ->toContain('min-h-11')
        ->toContain('focus-visible:outline')
        ->toContain('disabled:cursor-not-allowed')
        ->not->toContain('bg-gray-800')
        ->not->toContain('focus:ring-indigo');
});

test('native checkbox uses the Civic palette and a visible focus ring', function (): void {
    $source = file_get_contents(dirname(__DIR__, 2).'/resources/views/components/checkbox.blade.php');

    expect($source)->toContain('size-6')
        ->toContain('text-primary-700')
        ->toContain('focus-visible:ring-2')
        ->not->toContain('text-indigo-600');
});
