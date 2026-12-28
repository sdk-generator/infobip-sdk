<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Email\Resource1\Logs\Get\Content;
use \InfobipSDK\DTOs\Webhooks\ReceiveEmailDeliveryReports\Post\{EmailStatus, ErrorInfo};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Result extends DTO
{
    public string $applicationId;

    #[Format('int32')]
    public int $attemptCount;

    public string $browserLink;

    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public Content $content;

    public string $doneAt;

    public string $entityId;

    public ErrorInfo $error;

    public string $messageId;

    public PriceInfo $price;

    public string $sendingIp;

    public string $sentAt;

    #[Format('int32')]
    public int $smsCount;

    public SmtpInfo $smtp;

    public EmailStatus $status;

    public int $timeToFirstAttempt;

    public string $to;
}
