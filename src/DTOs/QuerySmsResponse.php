<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SMSResponseDetailsArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class QuerySmsResponse extends DTO
{
    #[ResponseOnly]
    public string $bulkId;

    #[ResponseOnly]
    public SMSResponseDetailsArray $messages;
}
