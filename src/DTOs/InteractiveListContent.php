<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveListContent extends DTO
{
    #[Required]
    public InteractiveListActionContent $action;

    #[Required]
    public InteractiveBodyContent $body;

    public InteractiveFooterContent $footer;

    #[Discriminator('type', ['TEXT' => InteractiveListTextHeaderContent::class])]
    public InteractiveListTextHeaderContent $header;
}
