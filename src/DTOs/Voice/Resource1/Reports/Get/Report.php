<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Resource1\Reports\Get;

use \InfobipSDK\DTOs\VoiceError;
use \InfobipSDK\DTOs\Tts\Resource3\Logs\Get\{Price, SingleMessageStatus};
use \SDKRuntime\Models\DTO;

final class Report extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public VoiceError $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public Price $price;

    public string $sentAt;

    public SingleMessageStatus $status;

    public string $to;

    public VoiceData $voiceCall;
}
