<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    ALPHANUMERICREGISTRATION4AdditionalRequirements, ALPHANUMERICREGISTRATION4Feedback,
    ALPHANUMERICREGISTRATION4RequirementsFeedback
};
use \InfobipSDK\Enums\{Status5, Type13};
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
    public Status5 $status;

    public Type13 $type;
}
