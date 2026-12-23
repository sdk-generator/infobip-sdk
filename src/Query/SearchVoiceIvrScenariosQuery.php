<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class SearchVoiceIvrScenariosQuery extends QueryParams
{
    public string $label;

    public string $lastUsageDateSince;

    public string $lastUsageDateUntil;

    public string $name;

    #[Format('int32'), Range(min: 1)]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 50)]
    public int $pageSize;
}
