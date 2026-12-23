<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N87cf6d665490382407be009353007f071b1d6d4a375e96d31d3bf0b04b7fb3c7Tracking extends DTO
{
    #[RequestOnly]
    public string $baseUrl;

    #[RequestOnly]
    public string $processKey;

    #[RequestOnly]
    public string $track;

    #[RequestOnly]
    public string $type;
}
