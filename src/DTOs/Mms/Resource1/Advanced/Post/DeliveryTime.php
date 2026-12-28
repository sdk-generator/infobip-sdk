<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mms\Resource1\Advanced\Post;

use \SDKRuntime\Attributes\{Format, Range, RequestOnly};
use \SDKRuntime\Models\DTO;

final class DeliveryTime extends DTO
{
    #[RequestOnly, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[RequestOnly, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
