<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateStatus;
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateDetailsResponse extends DTO
{
    public string $certificateId;

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateStatus $certificateStatus;

    public string $issuedBy;

    public string $issuedTo;

    public string $serialNumber;

    public int $validFrom;

    public int $validUntil;
}
