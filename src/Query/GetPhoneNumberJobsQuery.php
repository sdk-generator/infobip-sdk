<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetPhoneNumberJobsQuery extends QueryParams
{
    public string $jobName;

    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $size;
}
