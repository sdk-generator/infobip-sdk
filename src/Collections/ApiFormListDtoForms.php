<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ApiFormDto;
use \TypedArray\TypedCollection;

final class ApiFormListDtoForms extends TypedCollection
{
    protected ApiFormDto $type;
}
