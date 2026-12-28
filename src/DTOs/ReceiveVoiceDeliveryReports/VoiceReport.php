<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveVoiceDeliveryReports;

use \InfobipSDK\DTOs\Error;
use \InfobipSDK\DTOs\VoiceReportsResponse\{Price, Status, VoiceData};
use \SDKRuntime\Models\DTO;

final class VoiceReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public Error $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public Price $price;

    public string $sentAt;

    public Status $status;

    public string $to;

    public VoiceData $voiceCall;
}
