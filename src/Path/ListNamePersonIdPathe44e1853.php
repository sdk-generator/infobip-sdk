<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Request\UriParams;

final class ListNamePersonIdPathe44e1853 extends UriParams
{
    #[Required, Length(min: 1)]
    public string $listName;

    #[Required, Range(min: 1)]
    public int $personId;
}
