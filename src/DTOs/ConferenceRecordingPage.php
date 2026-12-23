<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConferenceRecordingPageResults;
use \SDKRuntime\Models\DTO;

final class ConferenceRecordingPage extends DTO
{
    public PageInfo $paging;

    public ConferenceRecordingPageResults $results;
}
