<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallPageResults;
use \SDKRuntime\Models\DTO;

final class CallPage extends DTO
{
    public PageInfo $paging;

    public CallPageResults $results;
}
