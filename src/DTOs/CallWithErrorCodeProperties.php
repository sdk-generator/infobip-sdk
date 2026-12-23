<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CallWithErrorCodeProperties extends DTO
{
    public CallLog $callLog;
}
