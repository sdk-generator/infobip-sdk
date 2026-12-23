<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\EmailLogResponseResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class EmailLogResponse extends DTO
{
    #[ResponseOnly]
    public CursorPageInfo $cursor;

    public EmailLogResponseResults $results;
}
