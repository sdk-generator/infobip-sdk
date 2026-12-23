<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\{
    JobNameLastUpdatedFromLastUpdatedToPagePhoneNumbersRegisteredFromRegisteredToReputationAvailable17afdeb501ca23a0,
    JobNameLastUpdatedFromLastUpdatedToPagePhoneNumbersRegisteredFromRegisteredToReputationAvailableadc8c0ed1bd09e19,
    Strings
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class JobNameLastUpdatedFromLastUpdatedToPagePhoneNumbersRegisteredFromRegisteredToReputationAvailableSizeStatusQuery extends QueryParams
{
    public string $jobName;

    public string $lastUpdatedFrom;

    public string $lastUpdatedTo;

    #[Format('int32')]
    public int $page;

    public Strings $phoneNumbers;

    public string $registeredFrom;

    public string $registeredTo;

    public JobNameLastUpdatedFromLastUpdatedToPagePhoneNumbersRegisteredFromRegisteredToReputationAvailable17afdeb501ca23a0 $reputationAvailable;

    #[Format('int32')]
    public int $size;

    public JobNameLastUpdatedFromLastUpdatedToPagePhoneNumbersRegisteredFromRegisteredToReputationAvailableadc8c0ed1bd09e19 $status;
}
