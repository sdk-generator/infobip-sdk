<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\CallsEventWebhook\Post\CallRecording;
use \SDKRuntime\Models\DTO;

final class CallRecordingReadyProperties extends DTO
{
    public CallRecording $recording;
}
