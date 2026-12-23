<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveUrlButtonContent extends DTO
{
    #[Required]
    public InteractiveUrlButtonActionContent $action;

    #[Required]
    public InteractiveBodyContent $body;

    public InteractiveFooterContent $footer;

    #[Discriminator('type', ['DOCUMENT' => InteractiveUrlButtonDocumentHeaderContent::class, 'IMAGE' => InteractiveUrlButtonImageHeaderContent::class, 'TEXT' => InteractiveUrlButtonTextHeaderContent::class, 'VIDEO' => InteractiveUrlButtonVideoHeaderContent::class])]
    public InteractiveUrlButtonDocumentHeaderContent|InteractiveUrlButtonImageHeaderContent|InteractiveUrlButtonTextHeaderContent|InteractiveUrlButtonVideoHeaderContent $header;
}
