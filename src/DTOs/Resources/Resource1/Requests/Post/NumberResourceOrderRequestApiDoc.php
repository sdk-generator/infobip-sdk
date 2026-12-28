<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Requests\Post;

use \InfobipSDK\Collections\{FilledRequirementArray, Strings};
use \InfobipSDK\Collections\Resources\Resource1\Requests\Post\NumberResourceOrderRequestApiDoc\Capabilities;
use \InfobipSDK\DTOs\Resources\Resource1\Requests\Get\Platform;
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
