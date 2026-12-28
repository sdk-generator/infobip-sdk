<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\Platform;
use \InfobipSDK\Enums\{DialogHangupSource, PublicDialogState};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class DialogLogResponse extends DTO
{
    public string $callsConfigurationId;

    #[Length(max: 128)]
    public string $childCallId;

    #[Length(max: 128)]
    public string $dialogId;

    public int $duration;

    public string $endTime;

    public ErrorCodeInfo $errorCode;

    public string $establishTime;

    public DialogHangupSource $hangupSource;

    #[Length(max: 128)]
    public string $parentCallId;

    public Platform $platform;

    public DialogRecordingLog $recording;

    public string $startTime;

    public PublicDialogState $state;
}
