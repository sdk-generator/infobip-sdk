<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\Get\SubscriptionResponseArray;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Certificates\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class SubscriptionPage extends DTO
{
    public PageInfo $paging;

    public SubscriptionResponseArray $results;
}
