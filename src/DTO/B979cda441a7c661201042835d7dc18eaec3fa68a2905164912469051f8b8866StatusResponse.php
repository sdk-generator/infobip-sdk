<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse extends DTO
{
    public N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fStatusCode $Status;

    public string $message;
}
