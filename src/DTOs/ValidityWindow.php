<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ValidityWindow\AcceptableDays;
use \SDKRuntime\Models\DTO;

final class ValidityWindow extends DTO
{
    public AcceptableDays $acceptableDays;

    public AcceptableHours $acceptableHours;

    public string $endTime;

    public bool $oneTime;

    public string $startTime;
}
