<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ViberBotOpenUrlSettingsMediaPlayer extends DTO
{
    public bool $loop;

    public string $subtitle;

    public string $thumbnailUrl;

    public string $title;
}
