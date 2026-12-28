<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DeactivationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReportLineItem extends DTO
{
    #[Required]
    public string $date;

    #[Required]
    public string $destination;

    public string $newDestination;

    #[Required]
    public DeactivationType $type;
}
