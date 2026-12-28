<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{RcsTemplateApiStatus, RcsTemplateContentType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTemplateListItem extends DTO
{
    #[Required]
    public string $lastUpdate;

    #[Required]
    public string $name;

    #[Required]
    public RcsTemplateApiStatus $status;

    #[Required]
    public RcsTemplateContentType $type;
}
