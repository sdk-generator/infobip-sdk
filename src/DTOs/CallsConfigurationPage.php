<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallsConfigurationResponseArray;
use \SDKRuntime\Models\DTO;

final class CallsConfigurationPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public CallsConfigurationResponseArray $results;
}
