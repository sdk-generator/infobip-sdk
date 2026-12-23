<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99MarketingUpdateNotificationResponseContent extends DTO
{
    #[Length(min: 1)]
    public string $description;

    #[Length(min: 1)]
    public string $from;

    #[Length(min: 1)]
    public string $notificationMessagesStatus;

    #[Length(min: 1)]
    public string $sender;
}
