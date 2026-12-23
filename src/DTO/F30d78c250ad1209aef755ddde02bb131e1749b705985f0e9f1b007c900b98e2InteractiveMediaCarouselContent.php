<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveMediaCarouselContent extends DTO
{
    #[Discriminator('type', ['QUICK_REPLY' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2QuickReplyMediaCarouselAction::class, 'URL' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2UrlMediaCarouselAction::class]), Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2QuickReplyMediaCarouselAction|F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2UrlMediaCarouselAction $action;

    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveBodyWhatsAppContent $body;
}
