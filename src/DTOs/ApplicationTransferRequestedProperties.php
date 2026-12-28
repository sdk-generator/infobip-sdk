<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApplicationTransferRequestedProperties extends DTO
{
    #[Required]
    public Call $call;

    #[Format('int32')]
    public int $locationId;

    #[Required]
    public string $sourceApplicationId;

    public string $sourceCallsConfigurationId;

    #[Required]
    public string $transferId;
}
