<?php
declare(strict_types=1);

namespace InfobipSDK\Query\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers\Get\Query\{
    ReputationAvailable, Status
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $jobName;

    public string $lastUpdatedFrom;

    public string $lastUpdatedTo;

    #[Format('int32')]
    public int $page;

    public Strings $phoneNumbers;

    public string $registeredFrom;

    public string $registeredTo;

    public ReputationAvailable $reputationAvailable;

    #[Format('int32')]
    public int $size;

    public Status $status;
}
