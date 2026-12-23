<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsPlatformInfo extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    #[Length(min: 0, max: 255)]
    public string $entityId;
}
