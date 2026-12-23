<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\GeneralButtonType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddChannelGeneralButton extends DTO
{
    #[Required]
    public GeneralButtonType $type;
}
