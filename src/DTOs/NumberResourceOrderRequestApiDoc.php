<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{FilledRequirementArray, Strings};
use \InfobipSDK\Collections\NumberResourceOrderRequestApiDoc\Capabilities;
use \InfobipSDK\DTOs\AlphaResourceOrderApiDoc\Platform;
use \InfobipSDK\Enums\{NumberOfferClientType, ResourceNumberType};
use \SDKRuntime\Attributes\{Format, Length, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class NumberResourceOrderRequestApiDoc extends DTO
{
    #[Length(min: 0, max: 3)]
    public Strings $additionalContactEmails;

    #[Required]
    public Capabilities $capabilities;

    public NumberOfferClientType $clientType;

    #[Required]
    public string $countryCode;

    #[Required]
    public ResourceNumberType $numberType;

    public Platform $platform;

    #[Format('int32'), Range(min: 1, max: 49)]
    public int $quantity;

    public FilledRequirementArray $requirements;

    #[Wire('type')]
    public const string TYPE = 'NUMBER_PURCHASE';
}
