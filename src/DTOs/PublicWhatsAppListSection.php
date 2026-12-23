<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicWhatsAppListSectionItems;
use \SDKRuntime\Models\DTO;

final class PublicWhatsAppListSection extends DTO
{
    public PublicWhatsAppListSectionItems $items;

    public string $title;
}
