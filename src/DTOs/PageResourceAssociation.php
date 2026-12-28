<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ResourceAssociationResponseArray;
use \SDKRuntime\Models\DTO;

final class PageResourceAssociation extends DTO
{
    public PageApplicationPageInfo $paging;

    public ResourceAssociationResponseArray $results;
}
