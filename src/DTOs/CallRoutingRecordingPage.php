<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRoutingRecordingApiResponseArray;
use \SDKRuntime\Models\DTO;

final class CallRoutingRecordingPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public CallRoutingRecordingApiResponseArray $results;
}
