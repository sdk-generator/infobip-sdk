<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RCSSENDERLAUNCH4Feedback, RCSSENDERLAUNCH4RequirementsFeedback};
use \InfobipSDK\Enums\{Status10, Type22};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RCSSENDERLAUNCH4 extends DTO
{
    public RCSSENDERLAUNCH4Feedback $feedback;

    #[Required]
    public string $id;

    public string $note;

    public RCSSENDERLAUNCH4RequirementsFeedback $requirementsFeedback;

    #[Required]
    public Status10 $status;

    public Type22 $type;
}
