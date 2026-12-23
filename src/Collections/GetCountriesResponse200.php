<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PublicCountry;
use \TypedArray\TypedCollection;

final class GetCountriesResponse200 extends TypedCollection
{
    protected PublicCountry $type;
}
