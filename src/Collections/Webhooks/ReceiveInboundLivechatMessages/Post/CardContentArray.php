<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveInboundLivechatMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundLivechatMessages\Post\CardContent;
use \TypedArray\TypedCollection;

final class CardContentArray extends TypedCollection
{
    protected CardContent $type;
}
