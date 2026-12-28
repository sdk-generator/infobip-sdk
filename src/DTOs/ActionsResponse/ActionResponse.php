<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ActionsResponse;

use \InfobipSDK\Enums\ActionResponse\ActionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ActionResponse extends DTO
{
    public string $callbackData;

    public string $forwardUrl;

    #[Required]
    public string $key;

    #[Required]
    public ActionType $type;
}
