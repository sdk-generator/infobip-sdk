<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class NcResponseDetails extends DTO
{
    public NcError $error;

    #[ResponseOnly]
    public string $imsi;

    #[ResponseOnly]
    public string $mccMnc;

    #[ResponseOnly]
    public NetworkInformation $originalNetwork;

    #[ResponseOnly]
    public bool $ported;

    #[ResponseOnly]
    public NetworkInformation $portedNetwork;

    #[ResponseOnly]
    public bool $roaming;

    #[ResponseOnly]
    public NetworkInformation $roamingNetwork;

    #[ResponseOnly]
    public string $servingMSC;

    public NcStatus $status;

    #[ResponseOnly]
    public string $to;
}
