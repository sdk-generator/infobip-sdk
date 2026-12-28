<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RecordingPage\RecordingResponseArray;
use \SDKRuntime\Models\DTO;

final class RecordingPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public RecordingResponseArray $results;
}
