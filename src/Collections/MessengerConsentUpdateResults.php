<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessengerConsentUpdateResult;
use \TypedArray\TypedCollection;

final class MessengerConsentUpdateResults extends TypedCollection
{
    protected MessengerConsentUpdateResult $type;
}
