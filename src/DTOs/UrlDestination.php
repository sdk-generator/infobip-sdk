<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DestinationType2;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class UrlDestination extends DTO
{
    #[Format('int32'), Range(min: 1, max: 100)]
    public int $priority;

    #[Required]
    public DestinationType2 $type;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $weight;

    #[Discriminator('type', ['BASIC' => BasicUrlSecurityConfig::class, 'HMAC' => HmacUrlSecurityConfig::class])]
    public BasicUrlSecurityConfig|HmacUrlSecurityConfig $securityConfig;

    #[Pattern(''), Length(min: 1)]
    public string $url;
}
