<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MoReportResultArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class MoReportsResponse extends DTO
{
    #[Required, Format('int32')]
    public int $messageCount;

    #[Required, Format('int32')]
    public int $pendingMessageCount;

    #[Required]
    public MoReportResultArray $results;
}
