<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, RequestOnly};
use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bDeliveryTime extends DTO
{
    #[RequestOnly, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[RequestOnly, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
