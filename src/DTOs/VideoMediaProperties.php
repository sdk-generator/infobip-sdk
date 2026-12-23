<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VideoMediaProperties extends DTO
{
    public bool $blind;

    public bool $camera;

    public bool $screenShare;
}
