<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverMessageSeenReports\Post;

use \InfobipSDK\DTOs\Omni\Resource1\Reports\Get\Contact;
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
