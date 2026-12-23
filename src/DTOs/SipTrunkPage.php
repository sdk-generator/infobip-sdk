<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SipTrunkPageResults;
use \SDKRuntime\Models\DTO;

final class SipTrunkPage extends DTO
{
    public PageInfo $paging;

    public SipTrunkPageResults $results;
}
