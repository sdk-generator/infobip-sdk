<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ProductArray;
use \InfobipSDK\Enums\WhatsAppInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class WhatsAppOrderInboundMessageContent extends DTO
{
    public WhatsAppInboundMessageContentType $type;

    public string $catalogId;

    public ProductArray $items;

    public string $text;
}
