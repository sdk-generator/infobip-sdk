<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractiveOrderStatusContent extends DTO
{
    #[Required]
    public InteractiveOrderStatusActionContent $action;

    public InteractiveBodyContent $body;

    public InteractiveFooterContent $footer;
}
