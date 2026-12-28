<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicCallRecordingArray;
use \SDKRuntime\Models\DTO;

final class CallRecordingPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public PublicCallRecordingArray $results;
}
