<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BulkResponse extends DTO
{
    public string $bulkId;

    public string $sendAt;
}
