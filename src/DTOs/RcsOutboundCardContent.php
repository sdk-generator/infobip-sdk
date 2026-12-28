<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsOutboundCardContent\Suggestions;
use \InfobipSDK\DTOs\CardRcsApiMtContent\CardContent;
use \InfobipSDK\Enums\{Orientation, RcsOutboundCardContentAlignment, RcsOutboundMessageContentType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundCardContent extends DTO
{
    #[Required]
    public RcsOutboundCardContentAlignment $alignment;

    #[Required]
    public CardContent $content;

    #[Required]
    public Orientation $orientation;

    #[Length(min: 0, max: 11)]
    public Suggestions $suggestions;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
