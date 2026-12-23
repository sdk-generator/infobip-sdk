<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UserActivityPageResponseResults;
use \SDKRuntime\Models\DTO;

final class UserActivityPageResponse extends DTO
{
    public string $identity;

    public PageInfo6 $pageInfo;

    public UserActivityPageResponseResults $results;
}
