<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CallLinkDestination;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CallLinkApplication extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'CALL_LINK';

    public string $callLinkConfigId;

    public string $callLinkId;

    public string $destinationData;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CallLinkDestination $destinationType;

    public string $endTime;

    public string $id;

    public string $startTime;
}
