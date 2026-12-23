<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1BulkScheduleResponseBulks;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1BulkScheduleResponse extends DTO
{
    #[Required]
    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1BulkScheduleResponseBulks $bulks;

    #[Required]
    public string $externalBulkId;
}
