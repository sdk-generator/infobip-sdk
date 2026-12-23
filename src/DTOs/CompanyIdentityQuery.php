<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CompanyIdentityQuery extends DTO
{
    public string $domain;

    public string $externalId;

    public string $id;

    public string $name;
}
