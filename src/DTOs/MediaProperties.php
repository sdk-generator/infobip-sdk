<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MediaProperties extends DTO
{
    public AudioMediaProperties $audio;

    public VideoMediaProperties $video;
}
