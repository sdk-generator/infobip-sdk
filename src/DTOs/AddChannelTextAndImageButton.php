<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TextAndImageButtonType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddChannelTextAndImageButton extends DTO
{
    #[Required]
    public TextAndImageButtonType $type;
}
