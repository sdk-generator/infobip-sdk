<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TransferToQueueRequest extends DTO
{
    public string $queueId;
}
