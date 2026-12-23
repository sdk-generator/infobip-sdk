<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C8006fe0d154740d4f3e0ed89b54c9c54d35edf85894782dbfe7d9ae0ea23725UpdateStatusRequest extends DTO
{
    #[Required]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus $status;
}
