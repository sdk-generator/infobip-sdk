<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberRequirementSpecsRequestApiDocCapabilities;
use \InfobipSDK\Enums\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceNumberType
};
use \SDKRuntime\Attributes\{Format, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberRequirementSpecsRequestApiDoc extends DTO
{
    #[Required]
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberRequirementSpecsRequestApiDocCapabilities $capabilities;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType $clientType;

    #[Required]
    public string $countryCode;

    #[Required]
    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceNumberType $numberType;

    #[Format('int32'), Range(min: 1, max: 49)]
    public int $quantity;

    #[Wire('type')]
    public const string TYPE = 'NUMBER_PURCHASE';
}
