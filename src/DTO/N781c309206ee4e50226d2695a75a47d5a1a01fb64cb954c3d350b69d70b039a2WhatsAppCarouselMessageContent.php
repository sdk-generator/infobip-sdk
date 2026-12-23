<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppCarouselMessageContentCards;
use \InfobipSDK\Enums\{
    N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppCarouselActionType,
    N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppMessageContentType
};
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppCarouselMessageContent extends DTO
{
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppMessageContentType $type;

    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppCarouselActionType $actionType;

    public string $body;

    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2WhatsAppCarouselMessageContentCards $cards;
}
