<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{NUMBERPURCHASE4Numbers, NUMBERPURCHASE4RequirementsFeedback};
use \InfobipSDK\Enums\{NUMBERPURCHASE4Status, NUMBERPURCHASE4Type};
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
    public NUMBERPURCHASE4Status $status;

    public NUMBERPURCHASE4Type $type;
}
