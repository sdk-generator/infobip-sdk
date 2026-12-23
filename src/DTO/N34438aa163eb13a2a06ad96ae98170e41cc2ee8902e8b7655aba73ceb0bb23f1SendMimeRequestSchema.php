<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1SendMimeRequestSchema extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public string $callbackData;

    public string $clientPriority;

    public Strings $destinations;

    public string $entityId;

    public string $from;

    public bool $intermediateReport;

    public string $messageId;

    #[Required]
    public string $mimeMessage;

    public string $notifyContentType;

    public string $notifyUrl;

    public string $trackingUrl;
}
