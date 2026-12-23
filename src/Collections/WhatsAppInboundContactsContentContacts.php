<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InboundContact;
use \TypedArray\TypedCollection;

final class WhatsAppInboundContactsContentContacts extends TypedCollection
{
    protected InboundContact $type;
}
