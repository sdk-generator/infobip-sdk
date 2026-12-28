<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Delete\BatchDeleteEntry;

use \SDKRuntime\Models\DTO;

final class Query extends DTO
{
    public string $domain;

    public string $externalId;

    public string $id;

    public string $name;
}
