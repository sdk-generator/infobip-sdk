<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WhatsAppInboundOrderContent;

use \InfobipSDK\DTOs\WhatsAppInboundOrderContent\ProductItem;
use \TypedArray\TypedCollection;

final class ProductItemArray extends TypedCollection
{
    protected ProductItem $type;
}
