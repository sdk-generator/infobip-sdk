<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Collections\MessagesApiTemplateCarouselCard\Buttons;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateCarouselCard extends DTO
{
    public StringMap $body;

    public Buttons $buttons;

    #[Discriminator('type', ['IMAGE' => MessagesApiTemplateCarouselCardImageHeader::class, 'VIDEO' => MessagesApiTemplateCarouselCardVideoHeader::class]), Required]
    public MessagesApiTemplateCarouselCardImageHeader|MessagesApiTemplateCarouselCardVideoHeader $header;
}
