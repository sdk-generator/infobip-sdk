<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApplicationTransferRequest extends DTO
{
    public StringMap $customData;

    #[Required]
    public string $destinationCallsConfigurationId;

    public Platform2 $platform;

    public ApplicationTransferPropagationOptions $propagationOptions;

    #[Format('int32')]
    public int $timeout;
}
