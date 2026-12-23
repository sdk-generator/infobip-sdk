<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageCarouselCardButtons;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageCarouselCard extends DTO
{
    #[Required]
    public MessagesApiMessageCarouselCardBody $body;

    public MessagesApiMessageCarouselCardButtons $buttons;
}
