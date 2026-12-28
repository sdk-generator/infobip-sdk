<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DialogResponseArray;
use \SDKRuntime\Models\DTO;

final class DialogPage extends DTO
{
    public KnowledgeBasePageInfo $paging;

    public DialogResponseArray $results;
}
