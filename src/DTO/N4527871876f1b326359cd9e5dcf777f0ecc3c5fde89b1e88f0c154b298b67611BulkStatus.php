<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611BulkStatus extends DTO
{
    public string $bulkId;

    public string $startTime;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus $status;
}
