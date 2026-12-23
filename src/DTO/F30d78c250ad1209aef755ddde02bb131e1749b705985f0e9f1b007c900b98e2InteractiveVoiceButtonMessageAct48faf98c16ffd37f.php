<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveVoiceButtonMessageAct48faf98c16ffd37f extends DTO
{
    #[Length(min: 0, max: 20)]
    public string $buttonDisplayText;

    #[Length(min: 1, max: 512)]
    public string $callContextPayload;

    #[Format('int32'), Range(min: 1, max: 43200)]
    public int $callValidityPeriod;
}
