<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResponseBrandVetResults;
use \SDKRuntime\Models\DTO;

final class PageResponseBrandVet extends DTO
{
    public PageInfo $paging;

    public PageResponseBrandVetResults $results;
}
