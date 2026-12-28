<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource1\Bulks\Get;

use \SDKRuntime\Models\DTO;

final class BulkResponse extends DTO
{
    public string $bulkId;

    public string $sendAt;
}
