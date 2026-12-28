<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{FilledRequirementArray, FilledRequirementFeedbackArray, ProcuredNumberArray, Strings};
use \InfobipSDK\Collections\NumberResourceOrderApiDoc\Capabilities;
use \InfobipSDK\DTOs\AlphaResourceOrderApiDoc\Platform;
use \InfobipSDK\Enums\{NumberRequirementSpecsRequestApiDocType, NumberResourceOrderApiDocStatus, ResourceNumberType};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class NumberResourceOrderApiDoc extends DTO
{
    public Strings $additionalContactEmailAddresses;

    public Capabilities $capabilities;

    public string $countryCode;

    public string $id;

    public string $note;

    public ResourceNumberType $numberType;

    public ProcuredNumberArray $numbers;

    public Platform $platform;

    #[Format('int32')]
    public int $quantity;

    public string $requestedByEmailAddress;

    public string $requestedDate;

    public FilledRequirementArray $requirements;

    public FilledRequirementFeedbackArray $requirementsFeedback;

    public NumberResourceOrderApiDocStatus $status;

    public NumberRequirementSpecsRequestApiDocType $type;
}
