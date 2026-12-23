<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ListNamesQuery extends QueryParams
{
    #[Required]
    public Strings $listNames;
}
