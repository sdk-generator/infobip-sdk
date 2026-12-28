<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Omni\Resource1\Advanced\Post\DestinationArray;
use \InfobipSDK\DTOs\Omni\Resource1\Advanced\Post\VoiceData;
use \SDKRuntime\Attributes\{Length, RequestOnly};
use \SDKRuntime\Models\DTO;

final class OmniAdvancedRequest extends DTO
{
    #[RequestOnly]
    public string $bulkId;

    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    #[RequestOnly]
    public DestinationArray $destinations;

    #[RequestOnly]
    public EmailData $email;

    public bool $intermediateReport;

    #[RequestOnly]
    public KakaoAlimData $kakaoAlim;

    #[RequestOnly]
    public KakaoChinguData $kakaoChingu;

    #[RequestOnly]
    public LineData $line;

    public bool $notify;

    public string $notifyContentType;

    public string $notifyUrl;

    #[RequestOnly]
    public PushData $push;

    #[RequestOnly]
    public string $scenarioKey;

    public string $sendAt;

    #[RequestOnly]
    public SmsData $sms;

    #[RequestOnly]
    public VKontakteData $vKontakte;

    #[RequestOnly]
    public ViberData $viber;

    #[RequestOnly]
    public VoiceData $voice;

    public WhatsAppData $whatsApp;
}
