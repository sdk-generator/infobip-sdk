<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Base64EncodedFile extends DTO
{
    #[Required, Length(min: 1)]
    public string $contentType;

    #[Required, Length(min: 1)]
    public string $data;

    #[Required, Length(min: 1)]
    public string $fileName;
}
