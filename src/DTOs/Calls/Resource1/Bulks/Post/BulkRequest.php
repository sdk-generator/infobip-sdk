<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Bulks\Post;

use \InfobipSDK\Collections\BulkItemArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkRequest extends DTO
{
    public string $bulkId;

    #[Required]
    public string $callsConfigurationId;

    #[Required]
    public BulkItemArray $items;

    public Platform $platform;
}
