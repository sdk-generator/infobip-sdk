<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181RequestSchedulingSettings extends DTO
{
    #[Length(min: 0, max: 100)]
    public string $bulkId;

    public string $sendAt;

    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181SendingSpeedLimit $sendingSpeedLimit;
}
