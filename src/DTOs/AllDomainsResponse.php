<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DomainResponseArray;
use \InfobipSDK\DTOs\Email\Resource1\Domains\Get\Paging;
use \SDKRuntime\Models\DTO;

final class AllDomainsResponse extends DTO
{
    public Paging $paging;

    public DomainResponseArray $results;
}
