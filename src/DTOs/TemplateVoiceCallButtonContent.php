<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class TemplateVoiceCallButtonContent extends DTO
{
    #[Required]
    public string $type;

    #[Length(min: 1, max: 512)]
    public string $callContextPayload;

    #[Format('int32'), Range(min: 1, max: 43200)]
    public int $callValidityPeriod;
}
