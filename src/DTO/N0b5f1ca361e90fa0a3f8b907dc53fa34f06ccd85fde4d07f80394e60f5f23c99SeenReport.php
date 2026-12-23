<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99SeenReport extends DTO
{
    #[RequestOnly]
    public string $applicationId;

    #[RequestOnly]
    public N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99DlrContact $contact;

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
