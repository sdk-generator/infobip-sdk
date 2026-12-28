<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicConferenceRecordingArray;
use \SDKRuntime\Models\DTO;

final class ConferenceRecordingPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public PublicConferenceRecordingArray $results;
}
