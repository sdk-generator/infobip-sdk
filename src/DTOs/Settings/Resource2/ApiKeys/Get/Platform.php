<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Settings\Resource2\ApiKeys\Get;

use \InfobipSDK\Enums\Settings\Resource2\ApiKeys\Get\Action;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Platform extends DTO
{
    public Action $action;

    #[Required, Length(min: 1)]
    public string $applicationId;

    public string $entityId;

    #[ResponseOnly]
    public string $key;
}
