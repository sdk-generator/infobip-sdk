<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateCompaniesBodyCompaniesItemQuery extends DTO
{
    public string $domain;

    public string $externalId;

    public string $id;

    public string $name;
}
