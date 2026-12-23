<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbDeliveryTime extends DTO
{
    #[Required, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[Required, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
