<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ValidityWindowAcceptableDays;
use \SDKRuntime\Models\DTO;

final class ValidityWindow extends DTO
{
    public ValidityWindowAcceptableDays $acceptableDays;

    public AcceptableHours $acceptableHours;

    public string $endTime;

    public bool $oneTime;

    public string $startTime;
}
