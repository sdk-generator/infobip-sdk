<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1BulkUpdateStatusResponse extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus $status;
}
