<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type18;
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class VoiceCallButtonApiData extends DTO
{
    public Type18 $type;

    #[Format('int32'), Range(min: 1440, max: 43200)]
    public int $callValidityPeriod;

    #[Length(min: 0, max: 25)]
    public string $text;
}
