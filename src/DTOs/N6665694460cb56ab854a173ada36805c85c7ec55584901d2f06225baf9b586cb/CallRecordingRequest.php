<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N6665694460cb56ab854a173ada36805c85c7ec55584901d2f06225baf9b586cb;

/**
 * CallRecordingRequest
 */
final class CallRecordingRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'recordingType',
    ];

    public \InfobipSDK\Enums\RecordingChannelsEnum $channels;
    /**
     * Custom data.
     */
    public \InfobipSDK\DTOs\N6665694460cb56ab854a173ada36805c85c7ec55584901d2f06225baf9b586cb\CallRecordingRequest\CustomDataMap $customData;
    /**
     * Custom name for the recording's zip file. Applicable only when SFTP server is enabled on [Voice settings page](https://portal.infobip.com/apps/voice/recording/settings).
     * Using the same `filePrefix` will override the files on the SFTP server.
     */
    public string $filePrefix;
    public \InfobipSDK\Enums\RecordingTypeEnum $recordingType;
    public \InfobipSDK\Enums\VideoRecordingQualityEnum $videoRecordingQuality;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'channels' => is_string($value) ? $this->channels = \InfobipSDK\Enums\RecordingChannelsEnum::from($value) : parent::assignMember($name, $value),
            'customData' => $value instanceof \stdClass ? $this->customData = new \InfobipSDK\DTOs\N6665694460cb56ab854a173ada36805c85c7ec55584901d2f06225baf9b586cb\CallRecordingRequest\CustomDataMap($value) : parent::assignMember($name, $value),
            'filePrefix' => is_string($value) ? $this->filePrefix = $value : parent::assignMember($name, $value),
            'recordingType' => is_string($value) ? $this->recordingType = \InfobipSDK\Enums\RecordingTypeEnum::from($value) : parent::assignMember($name, $value),
            'videoRecordingQuality' => is_string($value) ? $this->videoRecordingQuality = \InfobipSDK\Enums\VideoRecordingQualityEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
