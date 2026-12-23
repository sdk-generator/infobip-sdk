<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SmppForwardActionDocs extends DTO
{
    #[Required]
    public MoActionType $type;

    public string $description;
}
