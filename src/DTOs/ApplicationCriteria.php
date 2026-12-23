<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CriteriaType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApplicationCriteria extends DTO
{
    #[Required]
    public CriteriaType $type;

    public string $callsConfigurationId;
}
