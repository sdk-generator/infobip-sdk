<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SMSBinaryMessage;
use \TypedArray\TypedCollection;

final class SMSBinaryMessageArray extends TypedCollection
{
    protected SMSBinaryMessage $type;
}
