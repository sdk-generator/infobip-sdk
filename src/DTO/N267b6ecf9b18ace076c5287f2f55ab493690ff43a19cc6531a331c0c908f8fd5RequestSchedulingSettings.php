<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5RequestSchedulingSettings extends DTO
{
    #[Length(min: 0, max: 100)]
    public string $bulkId;

    public string $sendAt;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5SendingSpeedLimit $sendingSpeedLimit;
}
