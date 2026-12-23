<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{WebhookRecordingCallRecordings, WebhookRecordingComposedFiles};
use \SDKRuntime\Models\DTO;

final class WebhookRecording extends DTO
{
    public WebhookRecordingCallRecordings $callRecordings;

    public WebhookRecordingComposedFiles $composedFiles;
}
