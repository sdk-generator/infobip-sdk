<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TimeUnit;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class A09fd2f38320e8e77c07ff55b0f3c0f934582962897bb3b86f1a032582a1cc60RcsSendRequest extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Discriminator('type', ['CARD' => B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CardRcsApiMtContent::class, 'CAROUSEL' => B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CarouselRcsApiMtContent::class, 'FILE' => B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62FileRcsApiMtContent::class, 'TEXT' => B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62TextRcsApiMtContent::class]), Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CardRcsApiMtContent|B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CarouselRcsApiMtContent|B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62FileRcsApiMtContent|B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62TextRcsApiMtContent $content;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    public string $from;

    public string $messageId;

    public string $notifyUrl;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SmsFailoverRequest $smsFailover;

    #[Required, Length(min: 1)]
    public string $to;

    #[Format('int32')]
    public int $validityPeriod;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TimeUnit $validityPeriodTimeUnit;
}
