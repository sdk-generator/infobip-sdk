<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRoutingRecordingPageResults;
use \SDKRuntime\Models\DTO;

final class CallRoutingRecordingPage extends DTO
{
    public PageInfo $paging;

    public CallRoutingRecordingPageResults $results;
}
