<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{PersonMemorySearchApiResponseCurrentFacts, PersonMemorySearchApiResponseResults};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PersonMemorySearchApiResponse extends DTO
{
    #[Required]
    public PersonMemorySearchApiResponseCurrentFacts $currentFacts;

    #[Required]
    public bool $expandedSearch;

    #[Required]
    public PersonMemorySearchApiResponseResults $results;

    public ?TimeRangeApiResponse $searchedTimeRange;
}
