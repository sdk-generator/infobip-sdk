<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{ApplicationType2, InfobipApplicationId};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InfobipApplication extends DTO
{
    public StringMap $customData;

    #[Required]
    public ApplicationType2 $type;

    public InfobipApplicationId $applicationId;
}
