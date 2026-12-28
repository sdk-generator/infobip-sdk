<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DialogLogResponseArray;
use \SDKRuntime\Models\DTO;

final class DialogLogPage extends DTO
{
    public KnowledgeBasePageInfo $paging;

    public DialogLogResponseArray $results;
}
