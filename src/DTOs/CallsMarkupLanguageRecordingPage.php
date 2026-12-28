<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MarkupLanguageRecordingApiResponseArray;
use \SDKRuntime\Models\DTO;

final class CallsMarkupLanguageRecordingPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public MarkupLanguageRecordingApiResponseArray $results;
}
