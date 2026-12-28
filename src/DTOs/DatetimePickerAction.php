<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DatetimePickerMode;
use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DatetimePickerAction extends DTO
{
    #[Required]
    public ActionType $type;

    #[Required, Length(min: 0, max: 300)]
    public string $data;

    public string $initial;

    #[Required, Length(min: 0, max: 20)]
    public string $label;

    public string $max;

    public string $min;

    #[Required]
    public DatetimePickerMode $mode;
}
