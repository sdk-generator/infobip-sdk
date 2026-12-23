<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{ALPHANUMERICREGISTRATION3Requirements, Strings};
use \InfobipSDK\Enums\{MessagesApiTrafficType, NumberOfferClientType};
use \SDKRuntime\Attributes\{Items, Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ALPHANUMERICREGISTRATION3 extends DTO
{
    #[Items(min: 0, max: 3)]
    public Strings $additionalContactEmails;

    #[Required]
    public string $countryCode;

    public AlphaFeatureOptInsApiDoc $featureOptIns;

    public Platform6 $platform;

    #[Required]
    public ALPHANUMERICREGISTRATION3Requirements $requirements;

    #[Required, Length(min: 3, max: 11)]
    public string $senderName;

    public NumberOfferClientType $trafficOrigin;

    public MessagesApiTrafficType $trafficType;

    #[Wire('type')]
    public const string TYPE = 'ALPHANUMERIC_REGISTRATION';
}
