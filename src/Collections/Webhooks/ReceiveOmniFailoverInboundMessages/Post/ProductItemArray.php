<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\ProductItem;
use \TypedArray\TypedCollection;

final class ProductItemArray extends TypedCollection
{
    protected ProductItem $type;
}
