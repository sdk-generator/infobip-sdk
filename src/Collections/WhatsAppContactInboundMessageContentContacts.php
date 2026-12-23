<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Contact4;
use \TypedArray\TypedCollection;

final class WhatsAppContactInboundMessageContentContacts extends TypedCollection
{
    protected Contact4 $type;
}
