<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Models\DTO;

final class OpenChannelMoActionDocs extends DTO
{
    public MoActionType $type;
}
