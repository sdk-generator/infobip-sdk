<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02OmniAdvancedRequestDestinations;
use \SDKRuntime\Attributes\{Length, RequestOnly};
use \SDKRuntime\Models\DTO;

final class N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02OmniAdvancedRequest extends DTO
{
    #[RequestOnly]
    public string $bulkId;

    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    #[RequestOnly]
    public N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02OmniAdvancedRequestDestinations $destinations;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11EmailData $email;

    public bool $intermediateReport;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11KakaoAlimData $kakaoAlim;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11KakaoChinguData $kakaoChingu;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11LineData $line;

    public bool $notify;

    public string $notifyContentType;

    public string $notifyUrl;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11PushData $push;

    #[RequestOnly]
    public string $scenarioKey;

    public string $sendAt;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11SmsData $sms;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11VKontakteData $vKontakte;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ViberData $viber;

    #[RequestOnly]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11VoiceData $voice;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11WhatsAppData $whatsApp;
}
