<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{
    Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77NotificationMessageReoptin,
    Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77UserTokenRefreshStatus
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77PageMarketingSubscriptionResponse extends DTO
{
    public string $creationDatetime;

    public Strings $customAudienceIds;

    public string $nextEligibleDatetime;

    public Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77NotificationMessageReoptin $notificationMessagesReoptin;

    public string $notificationMessagesTimezone;

    #[Required]
    public string $notificationMessagesToken;

    public string $recipientId;

    public string $title;

    public string $tokenExpiry;

    public Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77UserTokenRefreshStatus $userTokenStatus;
}
