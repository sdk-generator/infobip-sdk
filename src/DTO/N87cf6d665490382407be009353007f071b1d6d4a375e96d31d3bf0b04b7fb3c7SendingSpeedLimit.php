<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbSpeedLimitTimeUnit;
use \SDKRuntime\Attributes\{Format, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class N87cf6d665490382407be009353007f071b1d6d4a375e96d31d3bf0b04b7fb3c7SendingSpeedLimit extends DTO
{
    #[RequestOnly, Required, Format('int32')]
    public int $amount;

    #[RequestOnly]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbSpeedLimitTimeUnit $timeUnit;
}
