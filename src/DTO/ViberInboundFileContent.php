<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ViberInboundMessageContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ViberInboundFileContent extends DTO
{
    public string $fileName;

    public string $text;

    public string $trackingData;

    #[Required]
    public ViberInboundMessageContentType $type;

    public string $url;
}
