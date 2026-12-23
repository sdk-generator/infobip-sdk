<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveMediaCarouselContent extends DTO
{
    #[Discriminator('type', ['QUICK_REPLY' => QuickReplyMediaCarouselAction::class, 'URL' => UrlMediaCarouselAction::class]), Required]
    public QuickReplyMediaCarouselAction|UrlMediaCarouselAction $action;

    #[Required]
    public InteractiveBodyWhatsAppContent $body;
}
