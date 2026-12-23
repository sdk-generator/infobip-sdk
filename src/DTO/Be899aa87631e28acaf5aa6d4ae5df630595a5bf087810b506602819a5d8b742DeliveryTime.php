<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742DeliveryTime extends DTO
{
    #[Required, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[Required, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
