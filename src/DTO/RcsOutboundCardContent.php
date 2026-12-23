<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RcsOutboundCardContentSuggestions;
use \InfobipSDK\Enums\{
    MessagesApiMessageCardOptionsAlignmentEnum, MessagesApiMessageCardOptionsOrientationEnum,
    RcsOutboundMessageContentType
};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundCardContent extends DTO
{
    #[Required]
    public MessagesApiMessageCardOptionsAlignmentEnum $alignment;

    #[Required]
    public CardContent2 $content;

    #[Required]
    public MessagesApiMessageCardOptionsOrientationEnum $orientation;

    #[Items(min: 0, max: 11)]
    public RcsOutboundCardContentSuggestions $suggestions;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
