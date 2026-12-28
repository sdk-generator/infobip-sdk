<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallLinkConfigArray;
use \SDKRuntime\Models\DTO;

final class CallLinkConfigPage extends DTO
{
    public KnowledgeBasePageInfo $paging;

    public CallLinkConfigArray $results;
}
