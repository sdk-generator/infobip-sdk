<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class Send2faPinCodeOverSmsQuery extends QueryParams
{
    public bool $ncNeeded;
}
