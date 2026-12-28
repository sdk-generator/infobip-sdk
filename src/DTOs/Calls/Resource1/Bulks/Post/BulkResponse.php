<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Bulks\Post;

use \InfobipSDK\Collections\BulkCallArray;
use \SDKRuntime\Models\DTO;

final class BulkResponse extends DTO
{
    public string $bulkId;

    public BulkCallArray $calls;
}
