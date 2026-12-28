<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{NotificationMessageReoptin, UserTokenRefreshStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageMarketingSubscriptionResponse extends DTO
{
    public string $creationDatetime;

    public Strings $customAudienceIds;

    public string $nextEligibleDatetime;

    public NotificationMessageReoptin $notificationMessagesReoptin;

    public string $notificationMessagesTimezone;

    #[Required]
    public string $notificationMessagesToken;

    public string $recipientId;

    public string $title;

    public string $tokenExpiry;

    public UserTokenRefreshStatus $userTokenStatus;
}
