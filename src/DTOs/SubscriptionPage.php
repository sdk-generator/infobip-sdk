<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SubscriptionResponseArray;
use \InfobipSDK\DTOs\CertificateDetailsPage\PageInfo;
use \SDKRuntime\Models\DTO;

final class SubscriptionPage extends DTO
{
    public PageInfo $paging;

    public SubscriptionResponseArray $results;
}
