<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Calls\ByCallId\Answer\Post;

use \InfobipSDK\Enums\ActionStatus;
use \SDKRuntime\Models\DTO;

final class ActionResponse extends DTO
{
    public ActionStatus $status;
}
