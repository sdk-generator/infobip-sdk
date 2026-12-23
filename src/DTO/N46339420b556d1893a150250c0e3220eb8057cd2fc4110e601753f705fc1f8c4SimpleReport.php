<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\IntegrationType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4SimpleReport extends DTO
{
    #[RequestOnly]
    public IntegrationType $integrationType;

    public N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4SimpleReportMessage $message;

    #[RequestOnly]
    public string $callbackData;

    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public string $pairedMessageId;

    #[RequestOnly]
    public N3307df001c42dd833d79f33c79b6946b4d01c30ce33030254141df9a2298b3c8Price $price;

    #[RequestOnly]
    public string $receivedAt;

    #[RequestOnly]
    public string $to;
}
