<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateCompaniesBodyCompaniesItem extends DTO
{
    public UpdateCompaniesBodyCompaniesItemQuery $query;

    public UpdateCompaniesBodyCompaniesItemUpdate $update;
}
