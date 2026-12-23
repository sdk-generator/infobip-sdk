<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicCountry;
use \TypedArray\TypedCollection;

final class GetCountriesResponse200 extends TypedCollection
{
    protected PublicCountry $type;
}
