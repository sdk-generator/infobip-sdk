<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Tts\Resource3\Logs\Get\{Price, SingleMessageStatus};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class LogsReport extends DTO
{
    public string $bulkId;

    public string $doneAt;

    #[Format('int32')]
    public int $duration;

    public VoiceError $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public Price $price;

    public string $sentAt;

    public SingleMessageStatus $status;

    public string $text;

    public string $to;
}
