<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicSipTrunkServiceAddressArray;
use \SDKRuntime\Models\DTO;

final class SipTrunkServiceAddressPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public PublicSipTrunkServiceAddressArray $results;
}
