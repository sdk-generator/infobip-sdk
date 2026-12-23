<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsOutboundTextContentSuggestions;
use \InfobipSDK\Enums\RcsOutboundMessageContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundTextContent extends DTO
{
    #[Items(min: 0, max: 11)]
    public RcsOutboundTextContentSuggestions $suggestions;

    #[Required, Length(min: 0, max: 3072)]
    public string $text;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
