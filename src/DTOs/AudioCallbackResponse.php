<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AudioCallbackResponse extends DTO
{
    #[Required]
    public string $command;

    public string $fileId;

    public string $fileUrl;
}
