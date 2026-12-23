<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SeenReport2 extends DTO
{
    public string $applicationId;

    public string $campaignReferenceId;

    public string $entityId;

    public string $from;

    public string $messageId;

    public string $seenAt;

    public string $sentAt;

    public string $to;
}
