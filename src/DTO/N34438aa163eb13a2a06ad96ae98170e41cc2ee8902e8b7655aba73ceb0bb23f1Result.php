<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1Result extends DTO
{
    public string $applicationId;

    #[Format('int32')]
    public int $attemptCount;

    public string $browserLink;

    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1Content $content;

    public string $doneAt;

    public string $entityId;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1ErrorInfo $error;

    public string $messageId;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1PriceInfo $price;

    public string $sendingIp;

    public string $sentAt;

    #[Format('int32')]
    public int $smsCount;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1SmtpInfo $smtp;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailStatus $status;

    public int $timeToFirstAttempt;

    public string $to;
}
