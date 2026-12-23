<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14HmacAlgorithm,
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SecurityConfigType
};
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8HmacUrlSecurityConfig extends DTO
{
    #[Required]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SecurityConfigType $type;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14HmacAlgorithm $algorithm;

    #[RequestOnly]
    public string $secretKey;
}
