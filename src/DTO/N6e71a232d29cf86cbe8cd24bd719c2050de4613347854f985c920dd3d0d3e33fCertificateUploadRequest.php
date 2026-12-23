<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fCertificateUploadRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $certificateContent;

    #[Required, Pattern('^[a-zA-Z0-9._-]+$'), Length(min: 1, max: 255)]
    public string $certificateId;

    public string $passphrase;
}
