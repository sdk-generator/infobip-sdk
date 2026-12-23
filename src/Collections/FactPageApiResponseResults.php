<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FactApiResponse;
use \TypedArray\TypedCollection;

final class FactPageApiResponseResults extends TypedCollection
{
    protected FactApiResponse $type;
}
