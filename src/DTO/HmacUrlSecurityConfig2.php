<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{HmacAlgorithm, UrlSecurityConfigType};
use \SDKRuntime\Models\DTO;

final class HmacUrlSecurityConfig2 extends DTO
{
    public UrlSecurityConfigType $type;

    public HmacAlgorithm $algorithm;

    public string $secretKey;
}
