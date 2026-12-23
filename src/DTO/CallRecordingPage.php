<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CallRecordingPageResults;
use \SDKRuntime\Models\DTO;

final class CallRecordingPage extends DTO
{
    public PageInfo $paging;

    public CallRecordingPageResults $results;
}
