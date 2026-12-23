<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\QuickReplyMediaCarouselCardButtons;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class QuickReplyMediaCarouselCard extends DTO
{
    #[Required]
    public MediaCarouselCardBody $body;

    #[Required]
    public QuickReplyMediaCarouselCardButtons $buttons;

    #[Discriminator('type', ['IMAGE' => ImageMediaCarouselCardHeader::class, 'VIDEO' => VideoMediaCarouselCardHeader::class]), Required]
    public ImageMediaCarouselCardHeader|VideoMediaCarouselCardHeader $header;
}
