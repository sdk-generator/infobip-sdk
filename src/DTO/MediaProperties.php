<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MediaProperties extends DTO
{
    public AudioMediaProperties $audio;

    public VideoMediaProperties $video;
}
