<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class InteractiveVoiceButtonMessageActionWhatsAppContent extends DTO
{
    #[Length(min: 0, max: 20)]
    public string $buttonDisplayText;

    #[Length(min: 1, max: 512)]
    public string $callContextPayload;

    #[Format('int32'), Range(min: 1, max: 43200)]
    public int $callValidityPeriod;
}
