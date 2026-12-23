<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushBulkResponseTo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PushBulkResponse extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public int $messageCount;

    #[Required]
    public PushStatusResponse $status;

    #[Required]
    public PushBulkResponseTo $to;
}
