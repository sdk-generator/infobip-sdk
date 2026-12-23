<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EmailLog;
use \TypedArray\TypedCollection;

final class EmailLogResponseResults extends TypedCollection
{
    protected EmailLog $type;
}
