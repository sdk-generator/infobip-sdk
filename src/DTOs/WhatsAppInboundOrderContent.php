<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppInboundOrderContentProductItems;
use \InfobipSDK\Enums\WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundOrderContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    #[Length(min: 1)]
    public string $catalogId;

    #[Items(min: 1)]
    public WhatsAppInboundOrderContentProductItems $productItems;

    public string $text;
}
