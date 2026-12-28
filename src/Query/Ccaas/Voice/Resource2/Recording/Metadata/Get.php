<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Voice\Resource2\Recording\Metadata;

use \InfobipSDK\Enums\ContextDirection;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $callId;

    public string $conferenceId;

    public string $conversationId;

    public int $deletedAtFrom;

    public int $deletedAtTo;

    public string $deletedBy;

    public string $direction;

    public int $durationFrom;

    public int $durationTo;

    public string $filename;

    public string $mediaType;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $participantId;

    public string $participantIdentity;

    public string $participantName;

    public string $participantType;

    public string $recordingId;

    #[Format('int32'), Range(min: 1, max: 999)]
    public int $size;

    public string $sortBy;

    public ContextDirection $sortDirection;

    public int $startedAtFrom;

    public int $startedAtTo;

    public string $transferredFrom;

    public string $transferredFromQueue;

    public string $transferredTo;

    public string $transferredToQueue;
}
