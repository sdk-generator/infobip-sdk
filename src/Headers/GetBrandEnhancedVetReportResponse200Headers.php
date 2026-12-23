<?php
declare(strict_types=1);

namespace InfobipSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class GetBrandEnhancedVetReportResponse200Headers extends Headers
{
    #[Wire('Content-Disposition')]
    public string $ContentDisposition;

    #[Wire('Content-Length')]
    public int $ContentLength;
}
