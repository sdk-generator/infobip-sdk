<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NcLogResponseResults;
use \SDKRuntime\Models\DTO;

final class NcLogResponse extends DTO
{
    public NcLogResponseResults $results;
}
