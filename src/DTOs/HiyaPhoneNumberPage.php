<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicPhoneNumberArray;
use \SDKRuntime\Models\DTO;

final class HiyaPhoneNumberPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public PublicPhoneNumberArray $results;
}
