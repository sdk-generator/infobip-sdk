<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Provisioning\Resource2\SendingStrategies\Get\PriorityArray;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SssRequestV2 extends DTO
{
    #[Length(min: 1, max: 255)]
    public string $channel;

    public string $destinationCountryCode;

    public Platform $platform;

    public PriorityArray $priorities;

    public bool $useGeolocatedSender;

    public bool $useStickySender;
}
