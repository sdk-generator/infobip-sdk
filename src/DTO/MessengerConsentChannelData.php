<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\UserTokenRefreshStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessengerConsentChannelData extends DTO
{
    public string $notificationMessagesTimezone;

    #[Required]
    public string $notificationMessagesToken;

    public string $subscriptionPayload;

    public string $subscriptionTitle;

    public string $tokenExpiry;

    public UserTokenRefreshStatus $userTokenStatus;
}
