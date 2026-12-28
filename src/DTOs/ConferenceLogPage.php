<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConferenceLogResponseArray;
use \SDKRuntime\Models\DTO;

final class ConferenceLogPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public ConferenceLogResponseArray $results;
}
