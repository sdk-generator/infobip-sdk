<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ErrorProperties\ActionType;
use \SDKRuntime\Models\DTO;

final class ErrorProperties extends DTO
{
    public ActionType $actionType;

    public string $errorCode;

    public string $errorDetails;
}
