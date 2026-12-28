<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MmsPullActionDocs extends DTO
{
    #[Required]
    public MoActionType $type;

    public string $description;
}
