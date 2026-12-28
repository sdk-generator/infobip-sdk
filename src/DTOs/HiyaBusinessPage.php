<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicBusinessArray;
use \SDKRuntime\Models\DTO;

final class HiyaBusinessPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public PublicBusinessArray $results;
}
