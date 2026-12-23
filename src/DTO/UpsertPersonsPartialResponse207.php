<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpsertPersonsPartialResponse207 extends DTO
{
    public ErrorResponseV3 $errors;

    public UpsertSuccessResult $results;
}
