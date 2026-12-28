<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\Contact;
use \TypedArray\TypedCollection;

final class ContactArray extends TypedCollection
{
    protected Contact $type;
}
