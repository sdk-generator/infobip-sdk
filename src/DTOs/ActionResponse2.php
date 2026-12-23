<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionType4;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ActionResponse2 extends DTO
{
    public string $callbackData;

    public string $forwardUrl;

    #[Required]
    public string $key;

    #[Required]
    public ActionType4 $type;
}
