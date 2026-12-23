<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630DeliveryTimeFrom extends DTO
{
    #[RequestOnly, Required, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[RequestOnly, Required, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
