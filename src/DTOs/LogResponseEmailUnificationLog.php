<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LogResponseEmailUnificationLogResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class LogResponseEmailUnificationLog extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public LogResponseEmailUnificationLogResults $results;
}
