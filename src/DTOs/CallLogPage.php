<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallLogArray;
use \SDKRuntime\Models\DTO;

final class CallLogPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public CallLogArray $results;
}
