<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingServiceExceptionSupprea8734480ac47b605 extends DTO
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
