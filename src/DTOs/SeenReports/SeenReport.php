<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SeenReports;

use \SDKRuntime\Models\DTO;

final class SeenReport extends DTO
{
    public Contact $contact;

    public string $from;

    public string $messageId;

    public string $seenAt;

    public string $sendAt;

    public string $to;
}
