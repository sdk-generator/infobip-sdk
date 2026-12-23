<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\TemplateOrderStatusContentOrderStatuses;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateOrderStatusContent extends DTO
{
    #[Required]
    public TemplateOrderStatusContentOrderStatuses $orderStatuses;
}
