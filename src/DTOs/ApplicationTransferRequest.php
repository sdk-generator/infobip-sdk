<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\Platform;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApplicationTransferRequest extends DTO
{
    public StringMap $customData;

    #[Required]
    public string $destinationCallsConfigurationId;

    public Platform $platform;

    public ApplicationTransferPropagationOptions $propagationOptions;

    #[Format('int32')]
    public int $timeout;
}
