<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FileResponseArray;
use \InfobipSDK\DTOs\Webrtc\Resource1\Files\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class FilePageResponse extends DTO
{
    public PageInfo $pageInfo;

    public FileResponseArray $results;
}
