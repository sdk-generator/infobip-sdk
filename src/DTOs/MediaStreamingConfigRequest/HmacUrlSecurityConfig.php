<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MediaStreamingConfigRequest;

use \InfobipSDK\Enums\{HmacAlgorithm, UrlSecurityConfigType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class HmacUrlSecurityConfig extends DTO
{
    public UrlSecurityConfigType $type;

    #[Required]
    public HmacAlgorithm $algorithm;

    #[Required]
    public string $secretKey;
}
