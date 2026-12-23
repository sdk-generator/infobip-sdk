<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FormElementDto;
use \TypedArray\TypedCollection;

final class ApiFormDtoElements extends TypedCollection
{
    protected FormElementDto $type;
}
