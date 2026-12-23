<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode;
use \SDKRuntime\Models\DTO;

final class N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCodeResponse extends DTO
{
    public string $message;

    public N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode $statusCode;
}
