<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallLinkArray;
use \SDKRuntime\Models\DTO;

final class CallLinkPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public CallLinkArray $results;
}
