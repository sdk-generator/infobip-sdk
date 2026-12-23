<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionType4;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ActionRequest extends DTO
{
    public string $callbackData;

    public string $forwardUrl;

    #[Required]
    public ActionType4 $type;
}
