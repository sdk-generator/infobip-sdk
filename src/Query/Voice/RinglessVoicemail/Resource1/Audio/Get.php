<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Voice\RinglessVoicemail\Resource1\Audio;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Range(min: 0)]
    public int $page;

    #[Range(min: 1, max: 100)]
    public int $size;
}
