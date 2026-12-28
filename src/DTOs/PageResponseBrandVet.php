<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BrandVetArray;
use \SDKRuntime\Models\DTO;

final class PageResponseBrandVet extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public BrandVetArray $results;
}
