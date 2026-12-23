<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CertificateUploadRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $certificateContent;

    #[Required, Pattern('^[a-zA-Z0-9._-]+$'), Length(min: 1, max: 255)]
    public string $certificateId;

    public string $passphrase;
}
