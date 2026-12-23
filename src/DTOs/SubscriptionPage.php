<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SubscriptionPageResults;
use \SDKRuntime\Models\DTO;

final class SubscriptionPage extends DTO
{
    public PageInfo5 $paging;

    public SubscriptionPageResults $results;
}
