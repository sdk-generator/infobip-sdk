<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveFlowContent extends DTO
{
    #[Required]
    public InteractiveFlowActionContent $action;

    #[Required]
    public InteractiveBodyContent $body;

    public InteractiveFooterContent $footer;

    #[Discriminator('type', ['TEXT' => InteractiveFlowTextHeaderContent::class])]
    public InteractiveFlowTextHeaderContent $header;
}
