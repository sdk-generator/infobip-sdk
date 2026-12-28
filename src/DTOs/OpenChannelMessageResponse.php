<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OpenChannelMessageResponseStatus;
use \SDKRuntime\Models\DTO;

final class OpenChannelMessageResponse extends DTO
{
    public OpenChannelMessageResponseStatus $status;
}
