<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebrtcRecordingPageResponseResults;
use \SDKRuntime\Models\DTO;

final class WebrtcRecordingPageResponse extends DTO
{
    public PageInfo6 $pageInfo;

    public WebrtcRecordingPageResponseResults $results;
}
