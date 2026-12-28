<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\RoleType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AdvisorRole extends DTO
{
    public RoleType $type;

    #[Required]
    public Strings $advise;
}
