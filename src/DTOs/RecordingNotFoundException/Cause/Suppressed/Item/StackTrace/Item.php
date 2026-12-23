<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingNotFoundException\Cause\Suppressed\Item\StackTrace;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $classLoaderName;

    public string $className;

    public string $fileName;

    #[Format('int32')]
    public int $lineNumber;

    public string $methodName;

    public string $moduleName;

    public string $moduleVersion;

    public bool $nativeMethod;
}
