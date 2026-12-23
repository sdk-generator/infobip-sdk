<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Logo extends DTO
{
    #[Required]
    public Attachment2 $dark;

    #[Required]
    public Attachment2 $light;
}
