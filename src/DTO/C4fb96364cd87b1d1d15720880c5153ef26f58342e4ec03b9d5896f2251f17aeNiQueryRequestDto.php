<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNiQueryRequestDto extends DTO
{
    #[Required]
    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeAttributesRequestDto $attributes;

    #[Required]
    public string $callbackUrl;

    #[Required]
    public bool $consentGranted;

    #[Required]
    public string $phoneNumber;
}
