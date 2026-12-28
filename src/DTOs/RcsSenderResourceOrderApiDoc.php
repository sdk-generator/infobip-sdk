<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    FilledRequirementArray, FilledRequirementFeedbackArray, RcsSenderResourceOrderFeedbackApiDocArray, Strings
};
use \InfobipSDK\DTOs\AlphaResourceOrderApiDoc\Platform;
use \InfobipSDK\Enums\{RcsRequirementSpecsRequestApiDocType, ResourceOrderStatus, TrafficOrigin};
use \SDKRuntime\Models\DTO;

final class RcsSenderResourceOrderApiDoc extends DTO
{
    public Strings $additionalContactEmails;

    public string $countryCode;

    public Strings $excludedCarriers;

    public RcsSenderResourceOrderFeedbackApiDocArray $feedback;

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

    public RcsRequirementSpecsRequestApiDocType $type;
}
