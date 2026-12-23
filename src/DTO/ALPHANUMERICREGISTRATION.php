<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{MessagesApiTrafficType, NumberOfferClientType};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ALPHANUMERICREGISTRATION extends DTO
{
    #[Required]
    public string $countryCode;

    public AlphaRequirementSpecsFeatureOptInsApiDoc $featureOptIns;

    public NumberOfferClientType $trafficOrigin;

    public MessagesApiTrafficType $trafficType;

    #[Wire('type')]
    public const string TYPE = 'ALPHANUMERIC_REGISTRATION';
}
