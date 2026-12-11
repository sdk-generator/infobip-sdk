<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611;

/**
 * CallRecordingRequest
 */
final class CallRecordingRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'recordingType',
    ];

    protected const array VALIDATION = [
        'filePrefix' => [
            'minLength' => 1,
            'maxLength' => 214,
            'pattern' => '^[a-zA-Z0-9_\\-]*$',
        ],
    ];

    public \InfobipSDK\Enums\RecordingChannelsEnum $channels;
    public \InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\CallRecordingRequest\CustomDataMap $customData;
    public string $filePrefix {
        set {
            $this->assigning('filePrefix', $value);
            $this->filePrefix = $value;
        }
    }
    public \InfobipSDK\Enums\RecordingTypeEnum $recordingType;
    public \InfobipSDK\Enums\VideoRecordingQualityEnum $videoRecordingQuality;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'channels' => is_string($value) ? $this->channels = \InfobipSDK\Enums\RecordingChannelsEnum::from($value) : parent::assignMember($name, $value),
            'customData' => $value instanceof \stdClass ? $this->customData = new \InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\CallRecordingRequest\CustomDataMap($value) : parent::assignMember($name, $value),
            'filePrefix' => is_string($value) ? $this->filePrefix = $value : parent::assignMember($name, $value),
            'recordingType' => is_string($value) ? $this->recordingType = \InfobipSDK\Enums\RecordingTypeEnum::from($value) : parent::assignMember($name, $value),
            'videoRecordingQuality' => is_string($value) ? $this->videoRecordingQuality = \InfobipSDK\Enums\VideoRecordingQualityEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
