<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicWhatsAppListItemArray;
use \SDKRuntime\Models\DTO;

final class PublicWhatsAppListSection extends DTO
{
    public PublicWhatsAppListItemArray $items;

    public string $title;
}
