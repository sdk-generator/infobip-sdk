<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BulkMessageInfo2Messages;
use \SDKRuntime\Models\DTO;

final class BulkMessageInfo2 extends DTO
{
    public string $bulkId;

    public BulkMessageInfo2Messages $messages;
}
