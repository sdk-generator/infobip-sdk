<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RecordingPageResults;
use \SDKRuntime\Models\DTO;

final class RecordingPage extends DTO
{
    public PageInfo $paging;

    public RecordingPageResults $results;
}
