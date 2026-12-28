<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FileRecordingArray;
use \InfobipSDK\Collections\Webhooks\CallLinkStatusWebhook\Post\FileArray;
use \SDKRuntime\Models\DTO;

final class WebhookRecording extends DTO
{
    public FileRecordingArray $callRecordings;

    public FileArray $composedFiles;
}
