<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessengerConsentUpdateResult;
use \TypedArray\TypedCollection;

final class MessengerConsentUpdateResults extends TypedCollection
{
    protected MessengerConsentUpdateResult $type;
}
