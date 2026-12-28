<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloInboundFileContent extends DTO
{
    public ZaloInboundContentType $type;

    public string $checksum;

    public string $fileType;

    #[Required, Length(min: 1)]
    public string $name;

    public int $size;

    #[Required, Length(min: 1)]
    public string $url;
}
