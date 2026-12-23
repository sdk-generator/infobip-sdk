<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SssRequestV2Priorities;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SssRequestV2 extends DTO
{
    #[Length(min: 1, max: 255)]
    public string $channel;

    public string $destinationCountryCode;

    public N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1Platform $platform;

    public N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SssRequestV2Priorities $priorities;

    public bool $useGeolocatedSender;

    public bool $useStickySender;
}
