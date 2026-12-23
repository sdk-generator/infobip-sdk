<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    RCSSENDERLAUNCH2Feedback, RCSSENDERLAUNCH2Requirements, RCSSENDERLAUNCH2RequirementsFeedback, Strings
};
use \InfobipSDK\Enums\{RCSSENDERLAUNCH2Type, ResourceOrderStatus, TrafficOrigin};
use \SDKRuntime\Models\DTO;

final class RCSSENDERLAUNCH2 extends DTO
{
    public Strings $additionalContactEmails;

    public string $countryCode;

    public Strings $excludedCarriers;

    public RCSSENDERLAUNCH2Feedback $feedback;

    public string $id;

    public string $note;

    public Platform6 $platform;

    public string $requestedByEmailAddress;

    public string $requestedDate;

    public RCSSENDERLAUNCH2Requirements $requirements;

    public RCSSENDERLAUNCH2RequirementsFeedback $requirementsFeedback;

    public string $senderName;

    public ResourceOrderStatus $status;

    public TrafficOrigin $trafficOrigin;

    public RCSSENDERLAUNCH2Type $type;
}
