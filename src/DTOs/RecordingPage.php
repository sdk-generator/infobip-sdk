<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallLink\Resource1\Recordings\Get\RecordingResponseArray;
use \SDKRuntime\Models\DTO;

final class RecordingPage extends DTO
{
    public KnowledgeBasePageInfo $paging;

    public RecordingResponseArray $results;
}
