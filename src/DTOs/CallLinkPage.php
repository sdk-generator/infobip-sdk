<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallLinkPageResults;
use \SDKRuntime\Models\DTO;

final class CallLinkPage extends DTO
{
    public PageInfo $paging;

    public CallLinkPageResults $results;
}
