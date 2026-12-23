<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogsResponseResults;
use \SDKRuntime\Models\DTO;

final class LogsResponse extends DTO
{
    public LogsResponseResults $results;
}
