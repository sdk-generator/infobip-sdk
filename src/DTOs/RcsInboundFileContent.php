<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsInboundContentType;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class RcsInboundFileContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $contentType;

    #[Required, Length(min: 1)]
    public string $name;

    #[Required, Range(min: 0)]
    public int $size;

    #[Required]
    public RcsInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $url;
}
