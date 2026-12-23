<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RichContentFreeFormButtonType;
use \SDKRuntime\Models\DTO;

final class TextAndImageFreeFormAddChannelButton extends DTO
{
    public RichContentFreeFormButtonType $type;
}
