<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InboundContactMessage;

use \InfobipSDK\DTOs\InboundContactMessage\Contact;
use \TypedArray\TypedCollection;

final class ContactArray extends TypedCollection
{
    protected Contact $type;
}
