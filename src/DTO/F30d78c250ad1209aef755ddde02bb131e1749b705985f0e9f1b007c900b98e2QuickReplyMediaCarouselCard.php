<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2QuickReplyMediaCarouselCardButtons;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2QuickReplyMediaCarouselCard extends DTO
{
    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2MediaCarouselCardBody $body;

    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2QuickReplyMediaCarouselCardButtons $buttons;

    #[Discriminator('type', ['IMAGE' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ImageMediaCarouselCardHeader::class, 'VIDEO' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2VideoMediaCarouselCardHeader::class]), Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ImageMediaCarouselCardHeader|F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2VideoMediaCarouselCardHeader $header;
}
