<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\StandardVoiceResponse;

use \SDKRuntime\Models\DTO;

final class ResponseDetails extends DTO
{
    public string $messageId;

    public SingleMessageStatus $status;

    public string $to;
}
