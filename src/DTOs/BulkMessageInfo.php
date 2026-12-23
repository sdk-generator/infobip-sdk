<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BulkMessageInfoMessages;
use \SDKRuntime\Models\DTO;

final class BulkMessageInfo extends DTO
{
    public string $bulkId;

    public BulkMessageInfoMessages $messages;
}
