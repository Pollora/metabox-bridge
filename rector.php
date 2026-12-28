<?php

declare(strict_types=1);

use Pollora\Harness\Profile;
use Pollora\Harness\Rector\Preset;

return Preset::configure(__DIR__, Profile::Integration)
    ->withSkip([
        // Each skip says why, like the framework's rector.php.
        // Applications extend these abstract rows and models: `public $timestamps` and `public $incrementing` are the contract they override
        // or read, and the attributes of Laravel 13 exist only there, while the package still installs on the Laravel it requires.
        \RectorLaravel\Rector\Class_\WithoutTimestampsPropertyToWithoutTimestampsAttributeRector::class,
        \RectorLaravel\Rector\Class_\WithoutIncrementingPropertyToWithoutIncrementingAttributeRector::class,
        // It writes the concrete class of the template in the return type (`HasOne<CustomTableRow, $this>`), which drops the
        // `@template TRow` the method declares: a wrong type for every caller.
        \RectorLaravel\Rector\ClassMethod\AddGenericReturnTypeToRelationsRector::class,
    ]);
