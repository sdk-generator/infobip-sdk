<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TextAndImageFreeFormButtonType;
use \SDKRuntime\Models\DTO;

final class TextAndImageFreeFormAddChannelButton extends DTO
{
    public TextAndImageFreeFormButtonType $type;
}
