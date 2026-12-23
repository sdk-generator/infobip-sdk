<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\NumberOfferClientType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class RCSSENDERLAUNCH extends DTO
{
    #[Required]
    public string $countryCode;

    public Strings $excludedCarriers;

    #[Required]
    public NumberOfferClientType $trafficOrigin;

    #[Wire('type')]
    public const string TYPE = 'RCS_SENDER_LAUNCH';
}
