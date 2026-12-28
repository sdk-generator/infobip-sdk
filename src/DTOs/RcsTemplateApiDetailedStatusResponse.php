<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateApiCountryCoverageArray;
use \InfobipSDK\Enums\RcsTemplateApiStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTemplateApiDetailedStatusResponse extends DTO
{
    #[Required]
    public RcsTemplateApiCountryCoverageArray $coverage;

    #[Required]
    public string $name;

    #[Required]
    public RcsTemplateApiStatus $status;
}
