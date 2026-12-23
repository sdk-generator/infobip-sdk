<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Be917819c3f3f7072f44fe3d7909e7b833fe4857710e7f5ab585df108ef1ed5bApplicationTransferRequest extends DTO
{
    public StringMap $customData;

    #[Required]
    public string $destinationCallsConfigurationId;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;

    public Be917819c3f3f7072f44fe3d7909e7b833fe4857710e7f5ab585df108ef1ed5bApplicationTransferPropagationOptions $propagationOptions;

    #[Format('int32')]
    public int $timeout;
}
