<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866RecordingMetadataApiModel extends DTO
{
    public string $callId;

    public bool $composed;

    public string $conferenceId;

    public string $conversationId;

    public int $deletedAt;

    public string $deletedBy;

    public string $direction;

    public int $duration;

    public string $filename;

    public string $mediaType;

    public string $participantId;

    public string $participantIdentity;

    public string $participantName;

    public string $participantType;

    public string $recordingId;

    public string $recordingStatus;

    public string $sftpPath;

    public int $startedAt;

    public string $transferredFrom;

    public string $transferredFromQueue;

    public string $transferredTo;

    public string $transferredToQueue;
}
