<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CertificateStatus;
use \SDKRuntime\Models\DTO;

final class CertificateStatusResponse extends DTO
{
    public string $certificateId;

    public CertificateStatus $status;
}
