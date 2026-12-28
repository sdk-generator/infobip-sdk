<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FilePage\FileArray;
use \SDKRuntime\Models\DTO;

final class FilePage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public FileArray $results;
}
