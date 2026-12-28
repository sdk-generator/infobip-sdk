<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PersonSummaryUpdatedPayload extends DTO
{
    #[Required]
    public Person $person;

    public string $summary;

    public string $updatedAt;
}
