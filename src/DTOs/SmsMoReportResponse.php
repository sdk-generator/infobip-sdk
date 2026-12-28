<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SmsMoReportArray;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SmsMoReportResponse extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    #[Format('int32')]
    public int $pendingMessageCount;

    public SmsMoReportArray $results;
}
