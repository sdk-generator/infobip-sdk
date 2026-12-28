<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class DatePickerPageOptions extends DTO
{
    public string $dateFormat;

    #[Length(min: 0, max: 200)]
    public string $labelText;

    public string $maximumDate;

    public string $minimumDate;

    public string $startDate;
}
