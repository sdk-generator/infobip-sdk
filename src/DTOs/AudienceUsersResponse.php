<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class AudienceUsersResponse extends DTO
{
    public string $audienceId;

    #[Format('int32')]
    public int $numInvalidEntries;

    #[Format('int32')]
    public int $numReceived;

    public SubscriptionInfo $subscriptionInfo;
}
