<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeFrom extends DTO
{
    #[RequestOnly, Required, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[RequestOnly, Required, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
