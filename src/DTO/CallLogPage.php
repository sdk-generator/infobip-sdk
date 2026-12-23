<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CallLogPageResults;
use \SDKRuntime\Models\DTO;

final class CallLogPage extends DTO
{
    public PageInfo $paging;

    public CallLogPageResults $results;
}
