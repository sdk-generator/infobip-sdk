<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{RCSSENDERLAUNCH3Requirements, Strings};
use \InfobipSDK\Enums\NumberOfferClientType;
use \SDKRuntime\Attributes\{Items, Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class RCSSENDERLAUNCH3 extends DTO
{
    #[Items(min: 0, max: 3)]
    public Strings $additionalContactEmails;

    #[Required]
    public string $countryCode;

    public Strings $excludedCarriers;

    public RcsSenderFeatureOptInsApiDoc $featureOptIns;

    public Platform6 $platform;

    #[Required]
    public RCSSENDERLAUNCH3Requirements $requirements;

    #[Required, Length(min: 1, max: 255)]
    public string $senderName;

    #[Required]
    public NumberOfferClientType $trafficOrigin;

    #[Wire('type')]
    public const string TYPE = 'RCS_SENDER_LAUNCH';
}
