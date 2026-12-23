<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OmniLogsResponseResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class OmniLogsResponse extends DTO
{
    #[ResponseOnly]
    public OmniLogsResponseResults $results;
}
