<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{CallDirection, RecordingStatusEvent};
use \SDKRuntime\Models\DTO;

final class RecordingStatusCallbackRequest extends DTO
{
    public string $callId;

    public CallDirection $direction;

    public CallbackEndpoint $endpoint;

    public string $from;

    public string $recordingFileId;

    public RecordingStatusEvent $recordingStatus;

    public string $startTime;

    public string $to;
}
