<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type16;
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaVoiceCallButtonApiData extends DTO
{
    public Type16 $type;

    #[Format('int32'), Range(min: 1440, max: 43200)]
    public int $callValidityPeriod;

    #[Length(min: 0, max: 25)]
    public string $text;
}
