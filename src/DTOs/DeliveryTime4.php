<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, RequestOnly};
use \SDKRuntime\Models\DTO;

final class DeliveryTime4 extends DTO
{
    #[RequestOnly, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[RequestOnly, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
