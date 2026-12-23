<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ErrorDetail;
use \TypedArray\TypedCollection;

final class ErrorResponseV3Details extends TypedCollection
{
    protected ErrorDetail $type;
}
