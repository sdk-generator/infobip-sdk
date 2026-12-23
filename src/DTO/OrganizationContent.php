<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OrganizationContent extends DTO
{
    public string $company;

    public string $department;

    public string $title;
}
