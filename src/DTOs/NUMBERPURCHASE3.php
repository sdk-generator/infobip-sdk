<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{NUMBERPURCHASE3Capabilities, NUMBERPURCHASE3Requirements, Strings};
use \InfobipSDK\Enums\{NumberOfferClientType, ResourceNumberType};
use \SDKRuntime\Attributes\{Format, Items, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class NUMBERPURCHASE3 extends DTO
{
    #[Items(min: 0, max: 3)]
    public Strings $additionalContactEmails;

    #[Required]
    public NUMBERPURCHASE3Capabilities $capabilities;

    public NumberOfferClientType $clientType;

    #[Required]
    public string $countryCode;

    #[Required]
    public ResourceNumberType $numberType;

    public Platform6 $platform;

    #[Format('int32'), Range(min: 1, max: 49)]
    public int $quantity;

    public NUMBERPURCHASE3Requirements $requirements;

    #[Wire('type')]
    public const string TYPE = 'NUMBER_PURCHASE';
}
