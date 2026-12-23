<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetConversationsRecordingMetadataQuery extends QueryParams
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

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14SortDirection $sortDirection;

    public int $startedAtFrom;

    public int $startedAtTo;

    public string $transferredFrom;

    public string $transferredFromQueue;

    public string $transferredTo;

    public string $transferredToQueue;
}
