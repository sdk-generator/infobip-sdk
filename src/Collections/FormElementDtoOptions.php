<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FormElementOptionDto;
use \TypedArray\TypedCollection;

final class FormElementDtoOptions extends TypedCollection
{
    protected FormElementOptionDto $type;
}
