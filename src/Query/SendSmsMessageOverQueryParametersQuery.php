<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Request\QueryParams;

final class SendSmsMessageOverQueryParametersQuery extends QueryParams
{
    public string $bulkId;

    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    public bool $flash;

    public string $from;

    public string $indiaDltContentTemplateId;

    public string $indiaDltPrincipalEntityId;

    public string $indiaDltTelemarketerId;

    public bool $intermediateReport;

    public string $languageCode;

    public string $notifyContentType;

    public string $notifyUrl;

    #[Required]
    public string $password;

    public string $processKey;

    public string $sendAt;

    #[Format('int32')]
    public int $southKoreaResellerCode;

    public string $text;

    #[Required]
    public Strings $to;

    public string $track;

    public string $trackingType;

    public string $transliteration;

    #[Format('int32')]
    public int $turkeyIysBrandCode;

    public string $turkeyIysRecipientType;

    #[Required]
    public string $username;

    public int $validityPeriod;
}
