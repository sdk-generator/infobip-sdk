<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundKakaoSangdamMessageDeliveryReports;

use \InfobipSDK\DTOs\{MessageError, MessagePrice, MessageStatus, Platform};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Platform $platform;

    public MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public MessageStatus $status;

    public string $to;
}
