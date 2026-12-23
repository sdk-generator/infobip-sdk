<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RichContentFreeFormButtonType;
use \SDKRuntime\Models\DTO;

final class RichContentFreeFormAddChannelButton extends DTO
{
    public RichContentFreeFormButtonType $type;
}
