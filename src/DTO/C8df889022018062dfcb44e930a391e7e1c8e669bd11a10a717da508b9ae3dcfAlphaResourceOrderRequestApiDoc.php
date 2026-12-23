<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderRequestApiDocRequirements, Strings
};
use \InfobipSDK\Enums\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTrafficType
};
use \SDKRuntime\Attributes\{Items, Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderRequestApiDoc extends DTO
{
    #[Items(min: 0, max: 3)]
    public Strings $additionalContactEmails;

    #[Required]
    public string $countryCode;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaFeatureOptInsApiDoc $featureOptIns;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPlatform $platform;

    #[Required]
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderRequestApiDocRequirements $requirements;

    #[Required, Length(min: 3, max: 11)]
    public string $senderName;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType $trafficOrigin;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTrafficType $trafficType;

    #[Wire('type')]
    public const string TYPE = 'ALPHANUMERIC_REGISTRATION';
}
