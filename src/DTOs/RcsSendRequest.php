<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TimeUnitValueRange;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsSendRequest extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Discriminator('type', ['CARD' => CardRcsApiMtContent::class, 'CAROUSEL' => CarouselRcsApiMtContent::class, 'FILE' => FileRcsApiMtContent::class, 'TEXT' => TextRcsApiMtContent::class]), Required]
    public CardRcsApiMtContent|CarouselRcsApiMtContent|FileRcsApiMtContent|TextRcsApiMtContent $content;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    public string $from;

    public string $messageId;

    public string $notifyUrl;

    public SmsFailoverRequest $smsFailover;

    #[Required, Length(min: 1)]
    public string $to;

    #[Format('int32')]
    public int $validityPeriod;

    public TimeUnitValueRange $validityPeriodTimeUnit;
}
