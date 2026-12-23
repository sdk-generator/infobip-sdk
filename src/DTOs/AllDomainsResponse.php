<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AllDomainsResponseResults;
use \SDKRuntime\Models\DTO;

final class AllDomainsResponse extends DTO
{
    public Paging $paging;

    public AllDomainsResponseResults $results;
}
