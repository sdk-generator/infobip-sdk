<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CertificateStatus;
use \SDKRuntime\Models\DTO;

final class CertificateDetailsResponse extends DTO
{
    public string $certificateId;

    public CertificateStatus $certificateStatus;

    public string $issuedBy;

    public string $issuedTo;

    public string $serialNumber;

    public int $validFrom;

    public int $validUntil;
}
