<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Subscriptions\Resource1\Profiles\Get\ProfileResponseArray;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Certificates\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class ProfilePage extends DTO
{
    public PageInfo $paging;

    public ProfileResponseArray $results;
}
