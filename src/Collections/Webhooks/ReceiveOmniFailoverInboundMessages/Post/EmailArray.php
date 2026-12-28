<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\Email;
use \TypedArray\TypedCollection;

final class EmailArray extends TypedCollection
{
    protected Email $type;
}
