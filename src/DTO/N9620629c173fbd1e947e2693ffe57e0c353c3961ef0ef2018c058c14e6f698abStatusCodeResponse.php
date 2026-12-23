<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode;
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse extends DTO
{
    public string $message;

    public N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode $statusCode;
}
