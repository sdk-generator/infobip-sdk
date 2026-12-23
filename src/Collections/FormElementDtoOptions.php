<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FormElementOptionDto;
use \TypedArray\TypedCollection;

final class FormElementDtoOptions extends TypedCollection
{
    protected FormElementOptionDto $type;
}
