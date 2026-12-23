<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRecordingPageResults;
use \SDKRuntime\Models\DTO;

final class CallRecordingPage extends DTO
{
    public PageInfo $paging;

    public CallRecordingPageResults $results;
}
