<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicDialogRecordingArray;
use \SDKRuntime\Models\DTO;

final class DialogRecordingPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public PublicDialogRecordingArray $results;
}
