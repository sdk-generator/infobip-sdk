<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RequestMediaStreamConfigType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MediaStreamingConfigRequest extends DTO
{
    #[Required, Length(min: 0, max: 128)]
    public string $name;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RequestMediaStreamConfigType $type;

    #[Required]
    public string $url;

    #[Discriminator('type', ['BASIC' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611BasicUrlSecurityConfig::class, 'HMAC' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611HmacUrlSecurityConfig::class])]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611BasicUrlSecurityConfig|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611HmacUrlSecurityConfig $securityConfig;
}
