<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\Url;
use \TypedArray\TypedCollection;

final class UrlArray extends TypedCollection
{
    protected Url $type;
}
