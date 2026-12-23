<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181DeliveryTime extends DTO
{
    #[Required, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[Required, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
