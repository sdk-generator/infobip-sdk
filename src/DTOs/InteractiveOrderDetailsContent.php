<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsContent extends DTO
{
    #[Required]
    public InteractiveOrderDetailsActionContent $action;

    #[Required]
    public InteractiveBodyContent $body;

    public InteractiveFooterContent $footer;

    #[Discriminator('type', ['IMAGE' => InteractiveOrderDetailsImageHeaderContent::class])]
    public InteractiveOrderDetailsImageHeaderContent $header;
}
