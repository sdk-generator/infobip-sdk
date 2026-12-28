<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OTTReportResponse\Results;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class OTTReportResponse extends DTO
{
    public Results $results;

    #[RequestOnly, Format('int32')]
    public int $messageCount;

    #[RequestOnly, Format('int32')]
    public int $pendingMessageCount;
}
