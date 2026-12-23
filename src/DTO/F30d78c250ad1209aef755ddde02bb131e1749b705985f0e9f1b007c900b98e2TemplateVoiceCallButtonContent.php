<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateVoiceCallButtonContent extends DTO
{
    #[Required]
    public string $type;

    #[Length(min: 1, max: 512)]
    public string $callContextPayload;

    #[Format('int32'), Range(min: 1, max: 43200)]
    public int $callValidityPeriod;
}
