<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode;
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse extends DTO
{
    public string $message;

    public N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode $statusCode;
}
