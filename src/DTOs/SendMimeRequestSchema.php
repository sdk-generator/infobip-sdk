<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendMimeRequestSchema extends DTO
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
