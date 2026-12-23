<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611TimeUnit;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class A09fd2f38320e8e77c07ff55b0f3c0f934582962897bb3b86f1a032582a1cc60RcsSendTemplateRequest extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62TemplateRcsApiMtContent $content;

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
