<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassMethod\NarrowObjectReturnTypeRector;
use Rector\Php82\Rector\Class_\ReadOnlyClassRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withSkip([
        __DIR__ . '/tests/TestApplication',
        // Public API and BC for extenders: a narrower return type breaks subclasses, not for a patch release.
        NarrowObjectReturnTypeRector::class,
        // Public API and BC for extenders: readonly classes change inheritance and mutation rules, not for a patch release.
        ReadOnlyClassRector::class,
    ])
    ->withPhpSets()
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        earlyReturn: true,
    );
