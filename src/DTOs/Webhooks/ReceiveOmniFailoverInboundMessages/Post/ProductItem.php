<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ProductItem extends DTO
{
    #[Required, Length(min: 0)]
    public string $currency;

    #[Required]
    public float $itemPrice;

    #[Required, Length(min: 0)]
    public string $productRetailerId;

    #[Required, Range(min: 1)]
    public int $quantity;
}
