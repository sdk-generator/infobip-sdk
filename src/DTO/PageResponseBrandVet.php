<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\PageResponseBrandVetResults;
use \SDKRuntime\Models\DTO;

final class PageResponseBrandVet extends DTO
{
    public PageInfo $paging;

    public PageResponseBrandVetResults $results;
}
