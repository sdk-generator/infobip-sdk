<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{WebhookRecordingCallRecordings, WebhookRecordingComposedFiles};
use \SDKRuntime\Models\DTO;

final class WebhookRecording extends DTO
{
    public WebhookRecordingCallRecordings $callRecordings;

    public WebhookRecordingComposedFiles $composedFiles;
}
