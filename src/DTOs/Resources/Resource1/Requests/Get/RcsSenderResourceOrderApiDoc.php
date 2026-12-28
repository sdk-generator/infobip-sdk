<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Requests\Get;

use \InfobipSDK\Collections\{
    FilledRequirementArray, FilledRequirementFeedbackArray, RcsSenderResourceOrderFeedbackApiDocArray, Strings
};
use \InfobipSDK\Enums\{ResourceOrderStatus, TrafficOrigin};
use \InfobipSDK\Enums\Resources\Resource1\Requests\Get\RcsSenderResourceOrderApiDocType;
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

    public RcsSenderResourceOrderApiDocType $type;
}
