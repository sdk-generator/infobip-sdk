<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SmsLogSmsMessageContent;
use \TypedArray\TypedCollection;

final class SmsLogSmsMessageContentArray extends TypedCollection
{
    protected SmsLogSmsMessageContent $type;
}
