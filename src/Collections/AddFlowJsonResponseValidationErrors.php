<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\AddFlowJsonValidationError;
use \TypedArray\TypedCollection;

final class AddFlowJsonResponseValidationErrors extends TypedCollection
{
    protected AddFlowJsonValidationError $type;
}
