<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallLinkDestination;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class CallLinkApplication extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'CALL_LINK';

    public string $callLinkConfigId;

    public string $callLinkId;

    public string $destinationData;

    public CallLinkDestination $destinationType;

    public string $endTime;

    public string $id;

    public string $startTime;
}
