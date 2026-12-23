<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ActionType3, DatetimePickerMode};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DatetimePickerAction extends DTO
{
    #[Required]
    public ActionType3 $type;

    #[Length(min: 0, max: 300)]
    public string $data;

    public string $initial;

    #[Length(min: 0, max: 20)]
    public string $label;

    public string $max;

    public string $min;

    public DatetimePickerMode $mode;
}
