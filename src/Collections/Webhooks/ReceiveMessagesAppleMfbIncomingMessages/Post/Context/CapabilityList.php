<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Context;

use \InfobipSDK\Enums\Capability;
use \TypedArray\TypedCollection;

final class CapabilityList extends TypedCollection
{
    protected Capability $type;
}
