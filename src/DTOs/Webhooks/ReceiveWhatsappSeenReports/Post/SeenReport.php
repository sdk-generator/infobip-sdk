<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveWhatsappSeenReports\Post;

use \InfobipSDK\DTOs\DlrContact;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class SeenReport extends DTO
{
    #[RequestOnly]
    public string $applicationId;

    #[RequestOnly]
    public DlrContact $contact;

    #[RequestOnly]
    public string $entityId;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public string $seenAt;

    #[RequestOnly]
    public string $sentAt;

    #[RequestOnly]
    public string $to;
}
