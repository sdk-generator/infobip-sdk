<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushConfigurationResponseArray;
use \InfobipSDK\DTOs\Webrtc\Resource1\Files\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class PushConfigurationPageResponse extends DTO
{
    public PageInfo $pageInfo;

    public PushConfigurationResponseArray $results;
}
