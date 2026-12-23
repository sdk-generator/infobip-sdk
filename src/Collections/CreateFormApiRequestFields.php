<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CreateFormFieldApiRequest;
use \TypedArray\TypedCollection;

final class CreateFormApiRequestFields extends TypedCollection
{
    protected CreateFormFieldApiRequest $type;
}
