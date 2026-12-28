<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApplicationTransferFailedProperties extends DTO
{
    #[Required]
    public string $destinationApplicationId;

    public string $destinationCallsConfigurationId;

    #[Required]
    public string $sourceApplicationId;

    public string $sourceCallsConfigurationId;

    #[Required]
    public string $transferId;
}
