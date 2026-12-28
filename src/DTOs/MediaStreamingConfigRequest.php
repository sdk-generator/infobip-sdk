<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Calls\Resource1\MediaStreamConfigs\Post\{BasicUrlSecurityConfig, HmacUrlSecurityConfig};
use \InfobipSDK\Enums\RequestMediaStreamConfigType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class MediaStreamingConfigRequest extends DTO
{
    #[Required, Length(min: 0, max: 128)]
    public string $name;

    #[Required]
    public RequestMediaStreamConfigType $type;

    #[Required]
    public string $url;

    #[Discriminator('type', ['BASIC' => BasicUrlSecurityConfig::class, 'HMAC' => HmacUrlSecurityConfig::class])]
    public BasicUrlSecurityConfig|HmacUrlSecurityConfig $securityConfig;
}
