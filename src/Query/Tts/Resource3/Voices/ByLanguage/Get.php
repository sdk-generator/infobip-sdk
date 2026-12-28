<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Tts\Resource3\Voices\ByLanguage;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $includeNeural;
}
