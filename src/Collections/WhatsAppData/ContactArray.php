<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WhatsAppData;

use \InfobipSDK\DTOs\WhatsAppData\Contact;
use \TypedArray\TypedCollection;

final class ContactArray extends TypedCollection
{
    protected Contact $type;
}
