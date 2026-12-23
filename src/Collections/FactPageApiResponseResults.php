<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FactApiResponse;
use \TypedArray\TypedCollection;

final class FactPageApiResponseResults extends TypedCollection
{
    protected FactApiResponse $type;
}
