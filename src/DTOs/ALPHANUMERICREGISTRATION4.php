<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    ALPHANUMERICREGISTRATION4AdditionalRequirements, ALPHANUMERICREGISTRATION4Feedback,
    ALPHANUMERICREGISTRATION4RequirementsFeedback
};
use \InfobipSDK\Enums\{ALPHANUMERICREGISTRATION4Status, ALPHANUMERICREGISTRATION4Type};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ALPHANUMERICREGISTRATION4 extends DTO
{
    public ALPHANUMERICREGISTRATION4AdditionalRequirements $additionalRequirements;

    public ALPHANUMERICREGISTRATION4Feedback $feedback;

    #[Required]
    public string $id;

    public string $note;

    public ALPHANUMERICREGISTRATION4RequirementsFeedback $requirementsFeedback;

    #[Required]
    public ALPHANUMERICREGISTRATION4Status $status;

    public ALPHANUMERICREGISTRATION4Type $type;
}
