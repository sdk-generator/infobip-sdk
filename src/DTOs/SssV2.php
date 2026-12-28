<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Provisioning\Resource2\SendingStrategies\Get\PriorityArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SssV2 extends DTO
{
    public string $channel;

    public string $destinationCountryCode;

    public Platform $platform;

    public PriorityArray $priorities;

    #[Required]
    public string $sendingStrategyId;

    #[Required]
    public bool $useGeolocatedSender;

    #[Required]
    public bool $useStickySender;
}
