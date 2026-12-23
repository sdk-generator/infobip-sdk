<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode;
use \SDKRuntime\Models\DTO;

final class N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187StatusCodeResponse extends DTO
{
    public string $message;

    public N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode $statusCode;
}
