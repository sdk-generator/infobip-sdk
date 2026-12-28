<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions\Get;

use \InfobipSDK\Enums\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions\Get\ActionType;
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
