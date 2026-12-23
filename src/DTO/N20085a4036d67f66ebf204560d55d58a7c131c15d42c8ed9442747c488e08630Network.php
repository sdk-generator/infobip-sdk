<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Network extends DTO
{
    #[ResponseOnly]
    public string $countryName;

    #[ResponseOnly]
    public string $countryPrefix;

    #[ResponseOnly]
    public int $networkId;

    #[ResponseOnly]
    public string $networkName;

    #[ResponseOnly]
    public string $networkPrefix;
}
