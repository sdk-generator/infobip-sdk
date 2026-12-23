<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{NumberPoolStatus, NumberPoolType, PolicyType};
use \SDKRuntime\Models\DTO;

final class NumberPool extends DTO
{
    public string $nnid;

    public string $numberPoolId;

    public NumberPoolStatus $numberPoolStatus;

    public NumberPoolType $numberPoolType;

    public PolicyType $policy;
}
