<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RinglessVoicemailMessageStatus;
use \TypedArray\TypedCollection;

final class SendResponse2Messages extends TypedCollection
{
    protected RinglessVoicemailMessageStatus $type;
}
