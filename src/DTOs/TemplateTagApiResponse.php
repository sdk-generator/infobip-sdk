<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TemplateTagApiResponse extends DTO
{
    public string $createdAt;

    public string $id;

    public string $name;

    public string $updatedAt;
}
