<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsOutboundCardContent\Suggestions;
use \InfobipSDK\DTOs\Ott\Rcs\Resource1\Message\Post\CardContent;
use \InfobipSDK\Enums\{Orientation, OttAlignment, RcsOutboundMessageContentType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundCardContent extends DTO
{
    #[Required]
    public OttAlignment $alignment;

    #[Required]
    public CardContent $content;

    #[Required]
    public Orientation $orientation;

    #[Length(min: 0, max: 11)]
    public Suggestions $suggestions;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
