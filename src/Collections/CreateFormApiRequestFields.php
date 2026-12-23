<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CreateFormFieldApiRequest;
use \TypedArray\TypedCollection;

final class CreateFormApiRequestFields extends TypedCollection
{
    protected CreateFormFieldApiRequest $type;
}
