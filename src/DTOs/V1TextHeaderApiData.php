<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\V1TextHeaderApiDataFormat;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class V1TextHeaderApiData extends DTO
{
    public V1TextHeaderApiDataFormat $format;

    #[Length(min: 1)]
    public string $text;
}
