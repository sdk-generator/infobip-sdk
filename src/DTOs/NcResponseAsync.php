<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NcResponseAsyncDetailsArray;
use \SDKRuntime\Models\DTO;

final class NcResponseAsync extends DTO
{
    public string $bulkId;

    public NcResponseAsyncDetailsArray $results;
}
