<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2AppleBusinessChat,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Email,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Facebook,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Instagram,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2InstagramDm,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2KakaoSangdam,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2KakaoTalk,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Line,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2LiveChat,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2OpenChannel,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Phone,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Push,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Telegram,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2TiktokBm,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2ViberBots,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Webpush,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Whatsapp,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2ZaloFollower
};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2 extends DTO
{
    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2AppleBusinessChat $appleBusinessChat;

    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Email $email;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Facebook $facebook;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Instagram $instagram;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2InstagramDm $instagramDm;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2KakaoSangdam $kakaoSangdam;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2KakaoTalk $kakaoTalk;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Line $line;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2LiveChat $liveChat;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2OpenChannel $openChannel;

    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Phone $phone;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Push $push;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Telegram $telegram;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2TiktokBm $tiktokBm;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2ViberBots $viberBots;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Webpush $webpush;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2Whatsapp $whatsapp;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPersonContactsV2ZaloFollower $zaloFollower;
}
