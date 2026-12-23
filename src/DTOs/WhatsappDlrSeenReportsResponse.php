<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsappDlrSeenReportsResponseResults;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class WhatsappDlrSeenReportsResponse extends DTO
{
    #[RequestOnly]
    public WhatsappDlrSeenReportsResponseResults $results;
}
