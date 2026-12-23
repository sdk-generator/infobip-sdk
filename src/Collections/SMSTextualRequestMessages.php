<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SMSTextualMessage;
use \TypedArray\TypedCollection;

final class SMSTextualRequestMessages extends TypedCollection
{
    protected SMSTextualMessage $type;
}
