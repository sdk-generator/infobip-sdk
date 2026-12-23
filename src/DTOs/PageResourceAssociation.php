<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResourceAssociationResults;
use \SDKRuntime\Models\DTO;

final class PageResourceAssociation extends DTO
{
    public PageInfo4 $paging;

    public PageResourceAssociationResults $results;
}
