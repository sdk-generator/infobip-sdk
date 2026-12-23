<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderRequestApiDocRequirements,
    Strings
};
use \InfobipSDK\Enums\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType;
use \SDKRuntime\Attributes\{Items, Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderRequestApiDoc extends DTO
{
    #[Items(min: 0, max: 3)]
    public Strings $additionalContactEmails;

    #[Required]
    public string $countryCode;

    public Strings $excludedCarriers;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderFeatureOptInsApiDoc $featureOptIns;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPlatform $platform;

    #[Required]
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderRequestApiDocRequirements $requirements;

    #[Required, Length(min: 1, max: 255)]
    public string $senderName;

    #[Required]
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType $trafficOrigin;

    #[Wire('type')]
    public const string TYPE = 'RCS_SENDER_LAUNCH';
}
