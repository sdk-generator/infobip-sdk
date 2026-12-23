<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{MessagesApiTemplateCarouselCardButtons, StringMap};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateCarouselCard extends DTO
{
    public StringMap $body;

    public MessagesApiTemplateCarouselCardButtons $buttons;

    #[Discriminator('type', ['IMAGE' => MessagesApiTemplateCarouselCardImageHeader::class, 'VIDEO' => MessagesApiTemplateCarouselCardVideoHeader::class]), Required]
    public MessagesApiTemplateCarouselCardImageHeader|MessagesApiTemplateCarouselCardVideoHeader $header;
}
