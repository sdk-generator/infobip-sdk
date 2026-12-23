<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{NUMBERPURCHASE4Numbers, NUMBERPURCHASE4RequirementsFeedback};
use \InfobipSDK\Enums\{Status12, Type21};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NUMBERPURCHASE4 extends DTO
{
    #[Required]
    public string $id;

    public string $note;

    public NUMBERPURCHASE4Numbers $numbers;

    public NUMBERPURCHASE4RequirementsFeedback $requirementsFeedback;

    #[Required]
    public Status12 $status;

    public Type21 $type;
}
