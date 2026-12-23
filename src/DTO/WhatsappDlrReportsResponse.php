<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\WhatsappDlrReportsResponseResults;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class WhatsappDlrReportsResponse extends DTO
{
    #[RequestOnly]
    public WhatsappDlrReportsResponseResults $results;
}
