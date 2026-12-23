<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Retry extends DTO
{
    #[Required, Format('int32')]
    public int $maxCount;

    #[Required, Format('int32')]
    public int $maxPeriod;

    #[Required, Format('int32')]
    public int $minPeriod;
}
