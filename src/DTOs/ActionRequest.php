<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions\Get\ActionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ActionRequest extends DTO
{
    public string $callbackData;

    public string $forwardUrl;

    #[Required]
    public ActionType $type;
}
