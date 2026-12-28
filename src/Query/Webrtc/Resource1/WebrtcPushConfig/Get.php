<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Webrtc\Resource1\WebrtcPushConfig;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $page;

    #[Required, Format('int32'), Range(min: 1, max: 100)]
    public int $size;
}
