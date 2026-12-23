<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class PlayFromUpload extends DTO
{
    #[Format('int32')]
    public int $actionId;

    public PlayFromUploadOptions $options;

    #[Required]
    public string $playFromUpload;
}
