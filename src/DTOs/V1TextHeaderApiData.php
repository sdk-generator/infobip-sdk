<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\V1DocumentHeaderApiDataFormat;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class V1TextHeaderApiData extends DTO
{
    public V1DocumentHeaderApiDataFormat $format;

    #[Required, Length(min: 1)]
    public string $text;
}
