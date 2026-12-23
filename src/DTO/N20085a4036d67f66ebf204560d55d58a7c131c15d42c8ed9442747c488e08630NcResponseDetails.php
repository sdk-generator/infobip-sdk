<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcResponseDetails extends DTO
{
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcError $error;

    #[ResponseOnly]
    public string $imsi;

    #[ResponseOnly]
    public string $mccMnc;

    #[ResponseOnly]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Network $originalNetwork;

    #[ResponseOnly]
    public bool $ported;

    #[ResponseOnly]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Network $portedNetwork;

    #[ResponseOnly]
    public bool $roaming;

    #[ResponseOnly]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Network $roamingNetwork;

    #[ResponseOnly]
    public string $servingMSC;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcStatus $status;

    #[ResponseOnly]
    public string $to;
}
