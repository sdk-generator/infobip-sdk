<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    ALPHANUMERICREGISTRATION2AdditionalRequirements, ALPHANUMERICREGISTRATION2Feedback,
    ALPHANUMERICREGISTRATION2Requirements, ALPHANUMERICREGISTRATION2RequirementsFeedback, Strings
};
use \InfobipSDK\Enums\{ALPHANUMERICREGISTRATION2Type, ResourceOrderStatus, TrafficOrigin, TrafficType};
use \SDKRuntime\Models\DTO;

final class ALPHANUMERICREGISTRATION2 extends DTO
{
    public Strings $additionalContactEmailAddresses;

    public ALPHANUMERICREGISTRATION2AdditionalRequirements $additionalRequirements;

    public string $countryCode;

    public ALPHANUMERICREGISTRATION2Feedback $feedback;

    public string $id;

    public string $note;

    public Platform6 $platform;

    public string $requestedByEmailAddress;

    public string $requestedDate;

    public ALPHANUMERICREGISTRATION2Requirements $requirements;

    public ALPHANUMERICREGISTRATION2RequirementsFeedback $requirementsFeedback;

    public string $senderName;

    public ResourceOrderStatus $status;

    public TrafficOrigin $trafficOrigin;

    public TrafficType $trafficType;

    public ALPHANUMERICREGISTRATION2Type $type;
}
