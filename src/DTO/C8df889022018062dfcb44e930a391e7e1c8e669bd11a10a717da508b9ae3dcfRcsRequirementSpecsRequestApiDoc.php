<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsRequirementSpecsRequestApiDoc extends DTO
{
    #[Required]
    public string $countryCode;

    public Strings $excludedCarriers;

    #[Required]
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType $trafficOrigin;

    #[Wire('type')]
    public const string TYPE = 'RCS_SENDER_LAUNCH';
}
