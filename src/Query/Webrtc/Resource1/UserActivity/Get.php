<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Webrtc\Resource1\UserActivity;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $endTime;

    #[Required]
    public string $identity;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $sessionId;

    #[Format('int32'), Range(min: 0, max: 100)]
    public int $size;

    public string $startTime;
}
