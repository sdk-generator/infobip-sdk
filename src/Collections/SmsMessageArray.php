<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SmsMessage;
use \TypedArray\TypedCollection;

final class SmsMessageArray extends TypedCollection
{
    protected SmsMessage $type;
}
