<?php

declare(strict_types=1);

use Pollora\Harness\Profile;
use Pollora\Harness\Rector\Preset;
use RectorLaravel\Rector\Class_\WithoutIncrementingPropertyToWithoutIncrementingAttributeRector;
use RectorLaravel\Rector\Class_\WithoutTimestampsPropertyToWithoutTimestampsAttributeRector;
use RectorLaravel\Rector\ClassMethod\AddGenericReturnTypeToRelationsRector;

return Preset::configure(__DIR__, Profile::Integration)
    ->withSkip([
        // Each skip says why, like the framework's rector.php.
        // Applications extend these abstract rows and models: `public $timestamps` and `public $incrementing` are the contract they override
        // or read, and the attributes of Laravel 13 exist only there, while the package still installs on the Laravel it requires.
        WithoutTimestampsPropertyToWithoutTimestampsAttributeRector::class,
        WithoutIncrementingPropertyToWithoutIncrementingAttributeRector::class,
        // It writes the concrete class of the template in the return type (`HasOne<CustomTableRow, $this>`), which drops the
        // `@template TRow` the method declares: a wrong type for every caller.
        AddGenericReturnTypeToRelationsRector::class,
    ]);
