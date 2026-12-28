<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractiveProductContent extends DTO
{
    #[Required]
    public InteractiveProductActionContent $action;

    public InteractiveBodyContent $body;

    public InteractiveFooterContent $footer;
}
