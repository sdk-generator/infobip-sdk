<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ApplicationTransferFinishedProperties extends DTO
{
    #[Required]
    public N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall $call;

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
