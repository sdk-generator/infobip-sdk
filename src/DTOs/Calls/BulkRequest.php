<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls;

use \InfobipSDK\Collections\BulkItemArray;
use \InfobipSDK\DTOs\CallRequest\Platform;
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
