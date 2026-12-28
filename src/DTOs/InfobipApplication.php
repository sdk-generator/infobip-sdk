<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\InfobipApplicationId;
use \InfobipSDK\Enums\Callrouting\Resource1\Routes\Get\ApplicationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InfobipApplication extends DTO
{
    public StringMap $customData;

    #[Required]
    public ApplicationType $type;

    #[Required]
    public InfobipApplicationId $applicationId;
}
