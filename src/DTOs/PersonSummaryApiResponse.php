<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PersonSummaryApiResponseFacts;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PersonSummaryApiResponse extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public PersonSummaryApiResponseFacts $facts;

    #[Required]
    public string $summary;
}
