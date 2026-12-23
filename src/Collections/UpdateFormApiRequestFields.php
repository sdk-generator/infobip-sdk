<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\UpdateFormFieldApiRequest;
use \TypedArray\TypedCollection;

final class UpdateFormApiRequestFields extends TypedCollection
{
    protected UpdateFormFieldApiRequest $type;
}
