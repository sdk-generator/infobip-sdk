<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveInboundWhatsappMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\Url;
use \TypedArray\TypedCollection;

final class UrlArray extends TypedCollection
{
    protected Url $type;
}
