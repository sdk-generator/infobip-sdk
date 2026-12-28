<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallArray;
use \SDKRuntime\Models\DTO;

final class CallPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public CallArray $results;
}
