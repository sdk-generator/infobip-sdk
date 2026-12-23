<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AddFlowJsonValidationError;
use \TypedArray\TypedCollection;

final class AddFlowJsonResponseValidationErrors extends TypedCollection
{
    protected AddFlowJsonValidationError $type;
}
