<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMoEventPaymentItem;
use \TypedArray\TypedCollection;

final class MessagesApiMoEventPaymentResponseContentItems extends TypedCollection
{
    protected MessagesApiMoEventPaymentItem $type;
}
