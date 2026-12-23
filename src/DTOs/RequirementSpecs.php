<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RequirementSpecsRequirements;
use \SDKRuntime\Models\DTO;

final class RequirementSpecs extends DTO
{
    public RequirementSpecsRequirements $requirements;
}
