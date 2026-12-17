<?php

declare(strict_types=1);

namespace Tests\Unit\Themes;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

use function Juaniquillo\BackendComponents\processThemes;

class TailwindThemePrimitivesTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function newThemeVariants(): array
    {
        return [
            'background white' => ['background', 'white', 'bg-white'],
            'background transparent' => ['background', 'transparent', 'bg-transparent'],
            'background success-lighter' => ['background', 'success-lighter', 'bg-green-200'],
            'background warning-lighter' => ['background', 'warning-lighter', 'bg-yellow-200'],
            'background secondary-lighter' => ['background', 'secondary-lighter', 'bg-gray-200'],
            'background warning-dark' => ['background', 'warning-dark', 'dark:bg-yellow-700'],
            'background secondary-light-dark' => ['background', 'secondary-light-dark', 'dark:bg-gray-400'],
            'background success-lighter-dark' => ['background', 'success-lighter-dark', 'dark:bg-green-800'],
            'background warning-lighter-dark' => ['background', 'warning-lighter-dark', 'dark:bg-yellow-800'],
            'background secondary-lighter-dark' => ['background', 'secondary-lighter-dark', 'dark:bg-gray-700'],

            'border default' => ['border', 'default', 'border-gray-200'],
            'border default-dark' => ['border', 'default-dark', 'dark:border-gray-700'],
            'border strong' => ['border', 'strong', 'border-gray-400'],
            'border strong-dark' => ['border', 'strong-dark', 'dark:border-gray-600'],

            'display inline-flex' => ['display', 'inline-flex', 'inline-flex'],
            'display inline-flex-md' => ['display', 'inline-flex-md', 'md:inline-flex'],
            'display inline-flex-lg' => ['display', 'inline-flex-lg', 'lg:inline-flex'],

            'text xs' => ['text', 'xs', 'text-xs'],

            'flex justify-between' => ['flex', 'justify-between', 'justify-between'],
            'flex shrink-0' => ['flex', 'shrink-0', 'shrink-0'],

            'padding chip' => ['padding', 'chip', 'px-2 py-1'],
        ];
    }

    #[Test]
    #[DataProvider('newThemeVariants')]
    public function new_theme_variants_resolve_to_expected_classes(string $theme, string $variant, string $expected): void
    {
        $this->assertSame($expected, processThemes([$theme => $variant]));
    }
}
