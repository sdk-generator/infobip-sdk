<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicCallRecordingArray;
use \SDKRuntime\Models\DTO;

final class CallRecordingPage extends DTO
{
    public KnowledgeBasePageInfo $paging;

    public PublicCallRecordingArray $results;
}
