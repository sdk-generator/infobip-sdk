<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CatalogButtonApiDataType;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class VoiceCallButtonApiData extends DTO
{
    public CatalogButtonApiDataType $type;

    #[Format('int32'), Range(min: 1440, max: 43200)]
    public int $callValidityPeriod;

    #[Required, Length(min: 0, max: 25)]
    public string $text;
}
