<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\NetworkState;
use \InfobipSDK\Enums\NumberRegistration\Resource1\Campaigns\ByCampaignId\NetworkStatuses\Get\Network;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class NetworkStatus extends DTO
{
    public string $brandTier;

    public string $messageClass;

    public Network $network;

    public NetworkState $state;

    #[Format('int32')]
    public int $throughput;
}
