<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UploadCallsAudioFileBody extends DTO
{
    #[Required]
    public string|UploadedFileInterface $file;
}
