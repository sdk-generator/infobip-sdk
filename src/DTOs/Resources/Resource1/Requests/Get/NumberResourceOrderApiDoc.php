<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Requests\Get;

use \InfobipSDK\Collections\{FilledRequirementArray, FilledRequirementFeedbackArray, ProcuredNumberArray, Strings};
use \InfobipSDK\Collections\Resources\Resource1\Requests\Get\NumberResourceOrderApiDoc\Capabilities;
use \InfobipSDK\Enums\ResourceNumberType;
use \InfobipSDK\Enums\Resources\Resource1\Requests\Get\{NumberResourceOrderApiDocStatus, NumberResourceOrderApiDocType};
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

    public NumberResourceOrderApiDocType $type;
}
