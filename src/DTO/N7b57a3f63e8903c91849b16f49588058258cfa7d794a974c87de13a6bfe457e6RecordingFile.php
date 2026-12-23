<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14FileFormat,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RecordingFileLocation,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SftpUploadStatus
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N7b57a3f63e8903c91849b16f49588058258cfa7d794a974c87de13a6bfe457e6RecordingFile extends DTO
{
    public string $creationTime;

    public int $duration;

    public string $endTime;

    public string $expirationTime;

    #[Required]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14FileFormat $fileFormat;

    public string $id;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RecordingFileLocation $location;

    public StringMap $multichannelMappingData;

    #[Required]
    public string $name;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SftpUploadStatus $sftpUploadStatus;

    public int $size;

    public string $startTime;
}
