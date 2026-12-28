<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\DialCallback\Post\{FilePlayContent, RecordingPlayContent, UrlPlayContent};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CapturePlayInstruction extends DTO
{
    #[Discriminator('type'), Required]
    public FilePlayContent|UrlPlayContent|RecordingPlayContent $content;
}
