<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    AlphaResourceOrderFeedbackApiDocArray, FilledRequirementArray, FilledRequirementFeedbackArray, Strings
};
use \InfobipSDK\Collections\AlphaResourceOrderApiDoc\AdditionalRequirements;
use \InfobipSDK\DTOs\AlphaResourceOrderApiDoc\Platform;
use \InfobipSDK\Enums\{AlphaRequirementSpecsRequestApiDocType, ResourceOrderStatus, TrafficOrigin, TrafficType};
use \SDKRuntime\Models\DTO;

final class AlphaResourceOrderApiDoc extends DTO
{
    public Strings $additionalContactEmailAddresses;

    public AdditionalRequirements $additionalRequirements;

    public string $countryCode;

    public AlphaResourceOrderFeedbackApiDocArray $feedback;

    public string $id;

    public string $note;

    public Platform $platform;

    public string $requestedByEmailAddress;

    public string $requestedDate;

    public FilledRequirementArray $requirements;

    public FilledRequirementFeedbackArray $requirementsFeedback;

    public string $senderName;

    public ResourceOrderStatus $status;

    public TrafficOrigin $trafficOrigin;

    public TrafficType $trafficType;

    public AlphaRequirementSpecsRequestApiDocType $type;
}
