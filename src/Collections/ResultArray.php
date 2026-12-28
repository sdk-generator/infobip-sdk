<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Result;
use \TypedArray\TypedCollection;

final class ResultArray extends TypedCollection
{
    protected Result $type;
}
