<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailLogResponseResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class EmailLogResponse extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public EmailLogResponseResults $results;
}
