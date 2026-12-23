<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveButtonsContent extends DTO
{
    #[Required]
    public InteractiveButtonsActionContent $action;

    #[Required]
    public InteractiveBodyContent $body;

    public InteractiveFooterContent $footer;

    #[Discriminator('type', ['DOCUMENT' => InteractiveButtonsDocumentHeaderContent::class, 'IMAGE' => InteractiveButtonsImageHeaderContent::class, 'TEXT' => InteractiveButtonsTextHeaderContent::class, 'VIDEO' => InteractiveButtonsVideoHeaderContent::class])]
    public InteractiveButtonsDocumentHeaderContent|InteractiveButtonsImageHeaderContent|InteractiveButtonsTextHeaderContent|InteractiveButtonsVideoHeaderContent $header;
}
