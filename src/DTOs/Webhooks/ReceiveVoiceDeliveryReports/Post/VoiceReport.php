<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveVoiceDeliveryReports\Post;

use \InfobipSDK\DTOs\Error;
use \InfobipSDK\DTOs\Webhooks\DeprecatedReceiveVoiceDeliveryReports\Post\{Price, Status};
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
