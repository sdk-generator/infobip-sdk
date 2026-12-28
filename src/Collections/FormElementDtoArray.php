<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FormElementDto;
use \TypedArray\TypedCollection;

final class FormElementDtoArray extends TypedCollection
{
    protected FormElementDto $type;
}
