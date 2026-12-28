<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Zalo;

use \InfobipSDK\Collections\Zalo\LogArray;
use \SDKRuntime\Models\DTO;

final class LogsResponse extends DTO
{
    public LogArray $results;
}
