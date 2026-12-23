<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BulkRequest2Items;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkRequest2 extends DTO
{
    public string $bulkId;

    #[Required]
    public string $callsConfigurationId;

    #[Required]
    public BulkRequest2Items $items;

    public Platform2 $platform;
}
