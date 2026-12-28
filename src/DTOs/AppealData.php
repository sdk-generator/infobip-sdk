<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AppealData extends DTO
{
    public string $appealDate;

    public string $appealReason;
}
