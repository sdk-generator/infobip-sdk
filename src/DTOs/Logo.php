<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Zalo\Resource1\Sender\BySender\Templates\Get\Attachment;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Logo extends DTO
{
    #[Required]
    public Attachment $dark;

    #[Required]
    public Attachment $light;
}
