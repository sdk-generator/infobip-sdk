<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class FileContent extends DTO
{
    #[Required, Pattern('.*\\.(docx?|dotx?|xlsx?|f?ods|f?odt|rtf|odf|txt|info|pdf|xps|pdax|eps|csv|xlsm|xltx)$'), Length(min: 0, max: 25)]
    public string $filename;

    #[Required, Pattern(''), Length(min: 1)]
    public string $mediaUrl;
}
