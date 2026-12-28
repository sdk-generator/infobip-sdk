<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessagesApiMessageDatePickerFormPageOptions extends DTO
{
    public string $dateFormat;

    public string $dateLabel;

    public string $maximumDate;

    public string $minimumDate;

    public string $startDate;
}
