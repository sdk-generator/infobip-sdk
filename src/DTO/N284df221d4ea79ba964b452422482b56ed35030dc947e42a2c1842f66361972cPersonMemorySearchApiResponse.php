<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonMemorySearchApiResponseCurrentFacts,
    N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonMemorySearchApiResponseResults
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonMemorySearchApiResponse extends DTO
{
    #[Required]
    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonMemorySearchApiResponseCurrentFacts $currentFacts;

    #[Required]
    public bool $expandedSearch;

    #[Required]
    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonMemorySearchApiResponseResults $results;

    public ?N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cTimeRangeApiResponse $searchedTimeRange;
}
