<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallLinkDestination;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class CallLinkApplication extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'CALL_LINK';

    public string $callLinkConfigId;

    #[Required]
    public string $callLinkId;

    #[Required]
    public string $destinationData;

    #[Required]
    public CallLinkDestination $destinationType;

    public string $endTime;

    #[Required]
    public string $id;

    public string $startTime;
}
