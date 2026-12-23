<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\ConnectionTestResult;
use \SDKRuntime\Models\DTO;

final class CertificateConnectionTestResponse extends DTO
{
    public string $certificateId;

    public Strings $failReasons;

    public string $hint;

    public ConnectionTestResult $result;

    public string $webhookUrl;
}
