<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CreateFormFieldApiRequest;
use \TypedArray\TypedCollection;

final class CreateFormFieldApiRequestArray extends TypedCollection
{
    protected CreateFormFieldApiRequest $type;
}
