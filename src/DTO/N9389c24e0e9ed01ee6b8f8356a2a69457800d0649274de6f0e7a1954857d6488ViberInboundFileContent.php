<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N450b8e1c5aa2576ea4225d97920eb07c6a588176f5f842cc401b6c579419dc38Type;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberInboundFileContent extends DTO
{
    public string $fileName;

    public string $text;

    public string $trackingData;

    #[Required]
    public N450b8e1c5aa2576ea4225d97920eb07c6a588176f5f842cc401b6c579419dc38Type $type;

    public string $url;
}
