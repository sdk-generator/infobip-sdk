<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ActionType2;
use \SDKRuntime\Models\DTO;

final class ErrorProperties extends DTO
{
    public ActionType2 $actionType;

    public string $errorCode;

    public string $errorDetails;
}
