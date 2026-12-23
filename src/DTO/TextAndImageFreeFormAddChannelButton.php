<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\TextAndImageFreeFormButtonType;
use \SDKRuntime\Models\DTO;

final class TextAndImageFreeFormAddChannelButton extends DTO
{
    public TextAndImageFreeFormButtonType $type;
}
