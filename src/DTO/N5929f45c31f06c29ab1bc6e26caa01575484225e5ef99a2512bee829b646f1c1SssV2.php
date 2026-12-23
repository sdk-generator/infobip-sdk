<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SssV2Priorities;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SssV2 extends DTO
{
    public string $channel;

    public string $destinationCountryCode;

    public N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1Platform $platform;

    public N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SssV2Priorities $priorities;

    #[Required]
    public string $sendingStrategyId;

    #[Required]
    public bool $useGeolocatedSender;

    #[Required]
    public bool $useStickySender;
}
