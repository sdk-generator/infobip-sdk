<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApplicationTransferFinishedProperties extends DTO
{
    #[Required]
    public Call $call;

    #[Required]
    public string $destinationApplicationId;

    public string $destinationCallsConfigurationId;

    #[Format('int32')]
    public int $locationId;

    #[Required]
    public string $sourceApplicationId;

    public string $sourceCallsConfigurationId;

    #[Required]
    public string $transferId;
}
