<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cRequestSchedulingSettings extends DTO
{
    #[Length(min: 0, max: 100)]
    public string $bulkId;

    public string $sendAt;

    public E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cSendingSpeedLimit $sendingSpeedLimit;
}
