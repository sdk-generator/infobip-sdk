<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ImageResponseArray;
use \SDKRuntime\Models\DTO;

final class ImagePage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public ImageResponseArray $results;
}
