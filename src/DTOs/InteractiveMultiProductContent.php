<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveMultiProductContent extends DTO
{
    #[Required]
    public InteractiveMultiProductActionContent $action;

    #[Required]
    public InteractiveBodyContent $body;

    public InteractiveFooterContent $footer;

    #[Discriminator('type', ['TEXT' => InteractiveMultiProductTextHeaderContent::class]), Required]
    public InteractiveMultiProductTextHeaderContent $header;
}
