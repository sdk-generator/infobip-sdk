<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215UrlDetails extends DTO
{
    public string $comment;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
