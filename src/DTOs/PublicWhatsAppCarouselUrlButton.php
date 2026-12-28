<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PublicWhatsAppCarouselUrlButton extends DTO
{
    public string $displayText;

    public string $url;
}
