<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsOutboundCardContentSuggestions;
use \InfobipSDK\Enums\{Alignment2, Orientation, RcsOutboundMessageContentType};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundCardContent extends DTO
{
    #[Required]
    public Alignment2 $alignment;

    #[Required]
    public CardContent2 $content;

    #[Required]
    public Orientation $orientation;

    #[Items(min: 0, max: 11)]
    public RcsOutboundCardContentSuggestions $suggestions;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
