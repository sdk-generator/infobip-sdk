<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Requests\Get;

use \InfobipSDK\Collections\{
    AlphaResourceOrderFeedbackApiDocArray, FilledRequirementArray, FilledRequirementFeedbackArray, Strings
};
use \InfobipSDK\Collections\Resources\Resource1\Requests\Get\AlphaResourceOrderApiDoc\AdditionalRequirements;
use \InfobipSDK\Enums\{ResourceOrderStatus, TrafficOrigin, TrafficType};
use \InfobipSDK\Enums\Resources\Resource1\Requests\Get\AlphaResourceOrderApiDocType;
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

    public AlphaResourceOrderApiDocType $type;
}
