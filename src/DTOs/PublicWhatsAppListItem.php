<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PublicWhatsAppListItem extends DTO
{
    public string $description;

    public string $id;

    public string $title;
}
