<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoChingu\Resource1\Messages\Post;

use \InfobipSDK\DTOs\UrlOptions;
use \SDKRuntime\Models\DTO;

final class DefaultMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;

    public UrlOptions $tracking;
}
