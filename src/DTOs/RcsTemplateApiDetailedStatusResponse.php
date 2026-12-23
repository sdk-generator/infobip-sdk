<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateApiDetailedStatusResponseCoverage;
use \InfobipSDK\Enums\RcsTemplateApiStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTemplateApiDetailedStatusResponse extends DTO
{
    #[Required]
    public RcsTemplateApiDetailedStatusResponseCoverage $coverage;

    #[Required]
    public string $name;

    #[Required]
    public RcsTemplateApiStatus $status;
}
