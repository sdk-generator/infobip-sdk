<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WhatsAppContactInboundMessageContent;

use \InfobipSDK\DTOs\WhatsAppContactInboundMessageContent\Contact;
use \TypedArray\TypedCollection;

final class ContactArray extends TypedCollection
{
    protected Contact $type;
}
