<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BatchPeopleUpdateBodyPeopleItem extends DTO
{
    public BatchPeopleUpdateBodyPeopleItemQuery $query;

    public BatchPeopleUpdateBodyPeopleItemUpdate $update;
}
