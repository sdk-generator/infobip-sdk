<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DialogRecordingPageResults;
use \SDKRuntime\Models\DTO;

final class DialogRecordingPage extends DTO
{
    public PageInfo $paging;

    public DialogRecordingPageResults $results;
}
