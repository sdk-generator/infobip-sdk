<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ProviderSenderLaunchStatus;
use \TypedArray\TypedCollection;

final class CountryCoverageProviders extends TypedCollection
{
    protected ProviderSenderLaunchStatus $type;
}
