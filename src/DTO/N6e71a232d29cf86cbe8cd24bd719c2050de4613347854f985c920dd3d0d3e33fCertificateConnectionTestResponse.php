<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fConnectionTestResult;
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateConnectionTestResponse extends DTO
{
    public string $certificateId;

    public Strings $failReasons;

    public string $hint;

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fConnectionTestResult $result;

    public string $webhookUrl;
}
