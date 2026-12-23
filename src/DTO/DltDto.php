<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DltDto extends DTO
{
    public string $contentTemplateId;

    #[Required]
    public string $principalEntityId;
}
