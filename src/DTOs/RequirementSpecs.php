<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RequirementSpecs\Requirements;
use \SDKRuntime\Models\DTO;

final class RequirementSpecs extends DTO
{
    public Requirements $requirements;
}
