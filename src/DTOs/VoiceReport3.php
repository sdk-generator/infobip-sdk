<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VoiceReport3 extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public Error4 $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public Price7 $price;

    public string $sentAt;

    public Status6 $status;

    public string $to;

    public VoiceData2 $voiceCall;
}
