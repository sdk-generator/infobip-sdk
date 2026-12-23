<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TextHeaderApiDataFormat;
use \SDKRuntime\Attributes\{Length, RequestOnly};
use \SDKRuntime\Models\DTO;

final class TextHeaderApiData extends DTO
{
    public TextHeaderApiDataFormat $format;

    #[RequestOnly, Length(min: 1)]
    public string $example;

    #[Length(min: 1)]
    public string $text;
}
