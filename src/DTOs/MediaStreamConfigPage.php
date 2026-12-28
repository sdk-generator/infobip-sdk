<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MediaStreamConfigPage\Results;
use \SDKRuntime\Models\DTO;

final class MediaStreamConfigPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public Results $results;
}
