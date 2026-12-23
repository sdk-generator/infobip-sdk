<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PersonSummaryFactApiResponse extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public string $value;
}
