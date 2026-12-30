<?php

declare(strict_types=1);

use Pollora\Harness\Profile;
use Pollora\Harness\Rector\Preset;
use Rector\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector;

return Preset::configure(__DIR__, Profile::Core)
    ->withSkip([
        // Each skip says why, like the framework's rector.php.
        // MetaDefinition is public and not final: `self` would narrow the types of its public signature (QA-05).
        OwnClassTypeToSelfRector::class,
    ]);
