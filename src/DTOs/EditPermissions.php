<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EditPermissions extends DTO
{
    public bool $canEditConfiguration;

    public bool $canEditNumber;
}
