<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14;

/**
 * CallRecording
 *
 * List of call recordings.
 */
final class CallRecording extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'callId' => [
            'maxLength' => 128,
        ],
    ];

    /**
     * Call identifier.
     */
    public string $callId {
        set {
            $this->assigning('callId', $value);
            $this->callId = $value;
        }
    }
    /**
     * Call direction.
     */
    public \InfobipSDK\Enums\CallDirectionEnum $direction;
    /**
     * Call endpoint. Represents a caller for the inbound calls and a callee for the outbound calls.
     */
    public string $endpoint;
    /**
     * Recording files.
     */
    public \InfobipSDK\Collections\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\RecordingFileArray $files;
    /**
     * Reason for recording failure. Empty if call did not fail.
     */
    public string $reason;
    /**
     * Status of call recording.
     */
    public \InfobipSDK\Enums\RecordingStatus\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Enum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'callId' => is_string($value) ? $this->callId = $value : parent::assignMember($name, $value),
            'direction' => is_string($value) ? $this->direction = \InfobipSDK\Enums\CallDirectionEnum::from($value) : parent::assignMember($name, $value),
            'endpoint' => is_string($value) ? $this->endpoint = $value : parent::assignMember($name, $value),
            'files' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->files = new \InfobipSDK\Collections\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\RecordingFileArray(\SDKGenerator\Runtime\Hydrator::models($value, \InfobipSDK\DTOs\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\RecordingFile::class)) : parent::assignMember($name, $value),
            'reason' => is_string($value) ? $this->reason = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \InfobipSDK\Enums\RecordingStatus\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Enum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
