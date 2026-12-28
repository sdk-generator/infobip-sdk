<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\CallLinkStatusWebhook\Post\File;
use \SDKRuntime\Models\DTO;

final class FileRecording extends DTO
{
    public string $callId;

    public File $file;
}
