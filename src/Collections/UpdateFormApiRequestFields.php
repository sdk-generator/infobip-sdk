<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UpdateFormFieldApiRequest;
use \TypedArray\TypedCollection;

final class UpdateFormApiRequestFields extends TypedCollection
{
    protected UpdateFormFieldApiRequest $type;
}
