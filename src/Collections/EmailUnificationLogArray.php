<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EmailUnificationLog;
use \TypedArray\TypedCollection;

final class EmailUnificationLogArray extends TypedCollection
{
    protected EmailUnificationLog $type;
}
