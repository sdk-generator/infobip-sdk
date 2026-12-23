<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Webhook extends DTO
{
    #[Discriminator('type', ['BASIC' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14BasicSecurityConfig::class, 'HMAC' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14HmacSecurityConfig::class])]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14BasicSecurityConfig|N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14HmacSecurityConfig $securityConfig;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
