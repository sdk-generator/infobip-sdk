<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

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

    #[Discriminator('type', ['BASIC' => BasicUrlSecurityConfig2::class, 'HMAC' => HmacUrlSecurityConfig2::class])]
    public BasicUrlSecurityConfig2|HmacUrlSecurityConfig2 $securityConfig;
}
