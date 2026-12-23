<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    RCSSENDERLAUNCH2Feedback, RCSSENDERLAUNCH2Requirements, RCSSENDERLAUNCH2RequirementsFeedback, Strings
};
use \InfobipSDK\Enums\{NumberOfferClientType, ResourceOrderStatus, Type15};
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

    public NumberOfferClientType $trafficOrigin;

    public Type15 $type;
}
