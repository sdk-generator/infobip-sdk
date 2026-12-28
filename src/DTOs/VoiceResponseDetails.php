<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\LogsReport\SingleMessageStatus;
use \SDKRuntime\Models\DTO;

final class VoiceResponseDetails extends DTO
{
    public string $messageId;

    public SingleMessageStatus $status;

    public string $to;
}
