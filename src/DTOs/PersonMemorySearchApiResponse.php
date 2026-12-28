<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{InteractionFactApiResponseArray, ScoredInteractionMemoryApiResponseArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PersonMemorySearchApiResponse extends DTO
{
    #[Required]
    public InteractionFactApiResponseArray $currentFacts;

    #[Required]
    public bool $expandedSearch;

    #[Required]
    public ScoredInteractionMemoryApiResponseArray $results;

    public ?TimeRangeApiResponse $searchedTimeRange;
}
