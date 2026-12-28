<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebrtcRecordingPageResponse\RecordingResponseArray;
use \InfobipSDK\DTOs\PushConfigurationPageResponse\PageInfo;
use \SDKRuntime\Models\DTO;

final class WebrtcRecordingPageResponse extends DTO
{
    public PageInfo $pageInfo;

    public RecordingResponseArray $results;
}
