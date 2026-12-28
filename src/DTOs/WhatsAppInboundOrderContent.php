<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Webhooks\ReceiveInboundWhatsappMessages\Post\ProductItemArray;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundOrderContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $catalogId;

    #[Required, Length(min: 1)]
    public ProductItemArray $productItems;

    public string $text;
}
