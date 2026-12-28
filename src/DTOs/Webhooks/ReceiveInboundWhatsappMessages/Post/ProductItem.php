<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ProductItem extends DTO
{
    #[Required, Length(min: 1)]
    public string $currency;

    #[Required]
    public float $itemPrice;

    #[Required, Length(min: 1)]
    public string $productRetailerId;

    #[Required, Format('int32'), Range(min: 1)]
    public int $quantity;
}
