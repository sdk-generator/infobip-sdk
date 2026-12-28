<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource3\Persons\Merge\Post;

use \InfobipSDK\DTOs\{ErrorResponseV3, MergeSuccessResult};
use \SDKRuntime\Models\DTO;

final class Response207 extends DTO
{
    public ErrorResponseV3 $errors;

    public MergeSuccessResult $results;
}
