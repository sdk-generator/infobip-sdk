<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Webrtc\Resource1\Recordings\Get\RecordingResponseArray;
use \InfobipSDK\DTOs\Webrtc\Resource1\Files\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class WebrtcRecordingPageResponse extends DTO
{
    public PageInfo $pageInfo;

    public RecordingResponseArray $results;
}
