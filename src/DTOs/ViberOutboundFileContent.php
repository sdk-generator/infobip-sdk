<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberOutboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundFileContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    #[Required, Pattern('.*\\.(docx?|dotx?|xlsx?|f?ods|f?odt|rtf|odf|txt|info|pdf|xps|pdax|eps|csv|xlsm|xltx)$'), Length(min: 1)]
    public string $fileName;

    #[Required, Pattern('^(https?)://.*$'), Length(min: 1)]
    public string $mediaUrl;
}
