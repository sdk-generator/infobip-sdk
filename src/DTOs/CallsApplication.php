<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\Callrouting\Resource1\Routes\Get\ApplicationType;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class CallsApplication extends DTO
{
    public StringMap $customData;

    #[Required]
    public ApplicationType $type;

    #[Required, Length(min: 1)]
    public string $applicationId;

    #[Format('int32'), Range(min: 1)]
    public int $timeout;
}
