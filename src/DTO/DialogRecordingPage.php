<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\DialogRecordingPageResults;
use \SDKRuntime\Models\DTO;

final class DialogRecordingPage extends DTO
{
    public PageInfo $paging;

    public DialogRecordingPageResults $results;
}
