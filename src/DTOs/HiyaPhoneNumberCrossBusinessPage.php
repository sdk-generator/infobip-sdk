<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicPhoneNumberCrossBusinessArray;
use \SDKRuntime\Models\DTO;

final class HiyaPhoneNumberCrossBusinessPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public PublicPhoneNumberCrossBusinessArray $results;
}
