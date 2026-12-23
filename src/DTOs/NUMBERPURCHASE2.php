<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    NUMBERPURCHASE2Capabilities, NUMBERPURCHASE2Numbers, NUMBERPURCHASE2Requirements,
    NUMBERPURCHASE2RequirementsFeedback, Strings
};
use \InfobipSDK\Enums\{NUMBERPURCHASE2Status, NUMBERPURCHASE2Type, ResourceNumberType};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class NUMBERPURCHASE2 extends DTO
{
    public Strings $additionalContactEmailAddresses;

    public NUMBERPURCHASE2Capabilities $capabilities;

    public string $countryCode;

    public string $id;

    public string $note;

    public ResourceNumberType $numberType;

    public NUMBERPURCHASE2Numbers $numbers;

    public Platform6 $platform;

    #[Format('int32')]
    public int $quantity;

    public string $requestedByEmailAddress;

    public string $requestedDate;

    public NUMBERPURCHASE2Requirements $requirements;

    public NUMBERPURCHASE2RequirementsFeedback $requirementsFeedback;

    public NUMBERPURCHASE2Status $status;

    public NUMBERPURCHASE2Type $type;
}
