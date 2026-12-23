<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SipTrunkServiceAddressPageResults;
use \SDKRuntime\Models\DTO;

final class SipTrunkServiceAddressPage extends DTO
{
    public PageInfo $paging;

    public SipTrunkServiceAddressPageResults $results;
}
