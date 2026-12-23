<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eDtmfCaptureRequest extends DTO
{
    public StringMap $customData;

    #[Format('int32')]
    public int $digitTimeout;

    #[Required, Format('int32')]
    public int $maxLength;

    #[Discriminator('type', ['FILE' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611FilePlayContent::class, 'RECORDING' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RecordingPlayContent::class, 'TEXT' => N00a1f95ecbb89787a99eae13916106d1d4d9cc2934634cfbf0d16daa73fd2cf0TextPlayContent::class, 'TTY' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TtyPlayContent::class, 'URL' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611UrlPlayContent::class])]
    public N00a1f95ecbb89787a99eae13916106d1d4d9cc2934634cfbf0d16daa73fd2cf0TextPlayContent|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611FilePlayContent|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RecordingPlayContent|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TtyPlayContent|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611UrlPlayContent $playContent;

    public string $terminator;

    #[Required, Format('int32')]
    public int $timeout;
}
