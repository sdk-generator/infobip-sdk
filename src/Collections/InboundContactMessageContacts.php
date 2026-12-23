<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Contact;
use \TypedArray\TypedCollection;

final class InboundContactMessageContacts extends TypedCollection
{
    protected Contact $type;
}
