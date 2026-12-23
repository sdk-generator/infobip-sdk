<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\NcLogResponseResults;
use \SDKRuntime\Models\DTO;

final class NcLogResponse extends DTO
{
    public NcLogResponseResults $results;
}
