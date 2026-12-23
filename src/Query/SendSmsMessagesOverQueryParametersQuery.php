<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Request\QueryParams;

final class SendSmsMessagesOverQueryParametersQuery extends QueryParams
{
    #[Length(min: 0, max: 100)]
    public string $bulkId;

    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    public bool $flash;

    public string $from;

    public bool $includeSmsCountInResponse;

    public string $indiaDltContentTemplateId;

    public string $indiaDltPrincipalEntityId;

    public string $indiaDltTelemarketerId;

    public bool $intermediateReport;

    public string $languageCode;

    public string $notifyContentType;

    public string $notifyUrl;

    public string $sendAt;

    #[Format('int32')]
    public int $southKoreaResellerCode;

    #[Length(min: 0, max: 66)]
    public string $southKoreaTitle;

    #[Required, Length(min: 1)]
    public string $text;

    #[Required]
    public Strings $to;

    public string $trackingType;

    public string $trackingUrl;

    public string $transliteration;

    #[Format('int32')]
    public int $turkeyIysBrandCode;

    public string $turkeyIysRecipientType;

    #[Format('int32')]
    public int $validityPeriod;
}
