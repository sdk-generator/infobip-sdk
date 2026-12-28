<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\Ccaas\Voice\Resource2\Recording\Download\ByRecordingId;

use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    public string $Range;
}
