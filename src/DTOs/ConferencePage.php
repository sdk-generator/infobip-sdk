<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConferenceArray;
use \SDKRuntime\Models\DTO;

final class ConferencePage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public ConferenceArray $results;
}
