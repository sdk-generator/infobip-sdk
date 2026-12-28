<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Policy extends DTO
{
    public string $policyId;

    public string $policyName;

    public string $severityId;

    public string $severityName;
}
