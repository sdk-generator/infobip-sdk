<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class DeletePhoneNumbersQuery extends QueryParams
{
    public string $jobName;

    public Strings $phoneNumbers;
}
