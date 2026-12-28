<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\RequirementsLookup\Post;

use \InfobipSDK\Collections\Resources\Resource1\RequirementsLookup\Post\NumberRequirementSpecsRequestApiDoc\Capabilities;
use \InfobipSDK\Enums\{NumberOfferClientType, ResourceNumberType};
use \SDKRuntime\Attributes\{Format, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class NumberRequirementSpecsRequestApiDoc extends DTO
{
    #[Required]
    public Capabilities $capabilities;

    public NumberOfferClientType $clientType;

    #[Required]
    public string $countryCode;

    #[Required]
    public ResourceNumberType $numberType;

    #[Format('int32'), Range(min: 1, max: 49)]
    public int $quantity;

    #[Wire('type')]
    public const string TYPE = 'NUMBER_PURCHASE';
}
