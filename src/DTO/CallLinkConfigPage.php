<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CallLinkConfigPageResults;
use \SDKRuntime\Models\DTO;

final class CallLinkConfigPage extends DTO
{
    public PageInfo $paging;

    public CallLinkConfigPageResults $results;
}
