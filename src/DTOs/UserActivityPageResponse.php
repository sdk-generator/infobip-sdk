<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UserActivityResponseArray;
use \InfobipSDK\DTOs\Webrtc\Resource1\Files\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class UserActivityPageResponse extends DTO
{
    public string $identity;

    public PageInfo $pageInfo;

    public UserActivityResponseArray $results;
}
