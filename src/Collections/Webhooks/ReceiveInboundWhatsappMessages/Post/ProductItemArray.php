<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveInboundWhatsappMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\ProductItem;
use \TypedArray\TypedCollection;

final class ProductItemArray extends TypedCollection
{
    protected ProductItem $type;
}
