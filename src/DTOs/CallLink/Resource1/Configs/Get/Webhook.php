<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallLink\Resource1\Configs\Get;

use \InfobipSDK\DTOs\{BasicSecurityConfig, HmacSecurityConfig};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Webhook extends DTO
{
    #[Discriminator('type', ['BASIC' => BasicSecurityConfig::class, 'HMAC' => HmacSecurityConfig::class])]
    public BasicSecurityConfig|HmacSecurityConfig $securityConfig;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
