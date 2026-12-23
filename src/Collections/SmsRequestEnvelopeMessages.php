<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SmsMessage;
use \TypedArray\TypedCollection;

final class SmsRequestEnvelopeMessages extends TypedCollection
{
    protected SmsMessage $type;
}
