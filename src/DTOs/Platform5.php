<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Action3;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Platform5 extends DTO
{
    public Action3 $action;

    #[Required, Length(min: 1)]
    public string $applicationId;

    public string $entityId;

    #[ResponseOnly]
    public string $key;
}
