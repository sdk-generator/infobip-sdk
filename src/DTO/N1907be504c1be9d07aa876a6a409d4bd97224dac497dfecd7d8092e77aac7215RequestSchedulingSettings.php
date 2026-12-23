<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215RequestSchedulingSettings extends DTO
{
    #[Length(min: 0, max: 100)]
    public string $bulkId;

    public string $sendAt;

    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215SendingSpeedLimit $sendingSpeedLimit;
}
