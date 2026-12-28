<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\UrlDestination\{BasicUrlSecurityConfig, HmacUrlSecurityConfig};
use \InfobipSDK\Enums\UrlDestinationResponse\DestinationType;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class UrlDestination extends DTO
{
    #[Format('int32'), Range(min: 1, max: 100)]
    public int $priority;

    #[Required]
    public DestinationType $type;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $weight;

    #[Discriminator('type', ['BASIC' => BasicUrlSecurityConfig::class, 'HMAC' => HmacUrlSecurityConfig::class])]
    public BasicUrlSecurityConfig|HmacUrlSecurityConfig $securityConfig;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
