<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsInboundSuggestionContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $postbackData;

    #[Required, Length(min: 1)]
    public string $text;

    #[Required]
    public RcsInboundContentType $type;
}
