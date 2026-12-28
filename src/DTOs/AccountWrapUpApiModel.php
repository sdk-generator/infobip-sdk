<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class AccountWrapUpApiModel extends DTO
{
    #[Required]
    public bool $canExtendWrapUp;

    #[Required]
    public bool $enabled;

    #[Required, Format('int32')]
    public int $wrapUpSeconds;
}
