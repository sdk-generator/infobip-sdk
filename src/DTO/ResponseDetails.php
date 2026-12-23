<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ResponseDetails extends DTO
{
    public string $messageId;

    public SingleMessageStatus2 $status;

    public string $to;
}
