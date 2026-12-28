<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DialogLogResponseArray;
use \SDKRuntime\Models\DTO;

final class DialogLogPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public DialogLogResponseArray $results;
}
