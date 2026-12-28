<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsSenderStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsSenderRequestAcceptedResponse extends DTO
{
    #[Required]
    public string $senderName;

    #[Required]
    public RcsSenderStatus $senderStatus;
}
