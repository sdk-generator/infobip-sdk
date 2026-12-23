<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VoiceResponseDetails extends DTO
{
    public string $messageId;

    public SingleMessageStatus $status;

    public string $to;
}
