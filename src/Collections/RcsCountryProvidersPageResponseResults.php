<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CountryProviders;
use \TypedArray\TypedCollection;

final class RcsCountryProvidersPageResponseResults extends TypedCollection
{
    protected CountryProviders $type;
}
