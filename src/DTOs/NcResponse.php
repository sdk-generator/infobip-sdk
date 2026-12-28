<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NcResponseDetailsArray;
use \SDKRuntime\Models\DTO;

final class NcResponse extends DTO
{
    public string $bulkId;

    public NcResponseDetailsArray $results;
}
