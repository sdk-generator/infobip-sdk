<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus;
use \SDKRuntime\Models\DTO;

final class B28487c847ed2327e816f04e75efdaf507ffcf1d938d91963e2ce7298453183fBulkStatusResponse extends DTO
{
    public string $bulkId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus $status;
}
