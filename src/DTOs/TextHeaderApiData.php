<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DocumentHeaderApiDataFormat;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class TextHeaderApiData extends DTO
{
    public DocumentHeaderApiDataFormat $format;

    #[RequestOnly, Required, Length(min: 1)]
    public string $example;

    #[Required, Length(min: 1)]
    public string $text;
}
