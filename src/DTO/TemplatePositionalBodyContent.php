<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplatePositionalBodyContent extends DTO
{
    #[Required]
    public string $type;

    public Strings $placeholders;
}
