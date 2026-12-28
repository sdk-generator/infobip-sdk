<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource3\Persons\Upsert\Patch;

use \InfobipSDK\DTOs\{ErrorResponseV3, UpsertSuccessResult};
use \SDKRuntime\Models\DTO;

final class Response207 extends DTO
{
    public ErrorResponseV3 $errors;

    public UpsertSuccessResult $results;
}
