<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\WhatsAppCarouselMessageContentCards;
use \InfobipSDK\Enums\{WhatsAppCarouselActionType, WhatsAppMessageContentType};
use \SDKRuntime\Models\DTO;

final class WhatsAppCarouselMessageContent extends DTO
{
    public WhatsAppMessageContentType $type;

    public WhatsAppCarouselActionType $actionType;

    public string $body;

    public WhatsAppCarouselMessageContentCards $cards;
}
