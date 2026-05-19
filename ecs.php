<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\Import\NoUnusedImportsFixer;
use PhpCsFixer\Fixer\Strict\DeclareStrictTypesFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;
use Symplify\EasyCodingStandard\ValueObject\Set\SetList;

return ECSConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
        __DIR__ . '/ecs.php',
    ])
    ->withSkip([
        __DIR__ . '/src/Resources',
        __DIR__ . '/src/Migration',
    ])
    ->withSets([
        SetList::PSR_12,
        SetList::STRICT,
        SetList::CLEAN_CODE,
    ])
    ->withRules([
        DeclareStrictTypesFixer::class,
        NoUnusedImportsFixer::class,
    ])
    ->withConfiguredRule(
        \PHP_CodeSniffer\Standards\Generic\Sniffs\PHP\ForbiddenFunctionsSniff::class,
        [
            'forbiddenFunctions' => [
                'var_dump' => null,
                'dump' => null,
                'dd' => null,
                'die' => null,
                'print_r' => null,
            ],
        ]
    );
