<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateOrderDetailsButtonContent extends DTO
{
    #[Required]
    public string $type;

    public TemplateOrderDetailsActionContent $action;
}
