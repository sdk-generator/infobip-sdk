<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Result, Status3};
use \SDKRuntime\Models\DTO;

final class Aaab91bc67ad6fdd15298ef61b480f76a93a7cae8c7684c83b1e909cda7f154fResultResponse extends DTO
{
    public N4503c9be2d8553d1e8648e283b9ba9017ae14f51177b500d7b5df7dc4842e4d2ErrorInfoResponse $error;

    public Result $result;

    public Status3 $status;

    public string $token;
}
