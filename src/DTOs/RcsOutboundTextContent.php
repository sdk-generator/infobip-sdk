<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsOutboundTextContent\Suggestions;
use \InfobipSDK\Enums\RcsOutboundMessageContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundTextContent extends DTO
{
    #[Length(min: 0, max: 11)]
    public Suggestions $suggestions;

    #[Required, Length(min: 0, max: 3072)]
    public string $text;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
