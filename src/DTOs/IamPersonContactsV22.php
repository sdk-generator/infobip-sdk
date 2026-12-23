<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    IamPersonContactsV22AppleBusinessChat, IamPersonContactsV22Email, IamPersonContactsV22Facebook,
    IamPersonContactsV22Instagram, IamPersonContactsV22InstagramDm, IamPersonContactsV22KakaoSangdam,
    IamPersonContactsV22KakaoTalk, IamPersonContactsV22Line, IamPersonContactsV22LiveChat,
    IamPersonContactsV22OpenChannel, IamPersonContactsV22Phone, IamPersonContactsV22Push, IamPersonContactsV22Telegram,
    IamPersonContactsV22TiktokBm, IamPersonContactsV22ViberBots, IamPersonContactsV22Webpush,
    IamPersonContactsV22Whatsapp, IamPersonContactsV22ZaloFollower
};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class IamPersonContactsV22 extends DTO
{
    #[ResponseOnly]
    public IamPersonContactsV22AppleBusinessChat $appleBusinessChat;

    public IamPersonContactsV22Email $email;

    #[ResponseOnly]
    public IamPersonContactsV22Facebook $facebook;

    #[ResponseOnly]
    public IamPersonContactsV22Instagram $instagram;

    #[ResponseOnly]
    public IamPersonContactsV22InstagramDm $instagramDm;

    #[ResponseOnly]
    public IamPersonContactsV22KakaoSangdam $kakaoSangdam;

    #[ResponseOnly]
    public IamPersonContactsV22KakaoTalk $kakaoTalk;

    #[ResponseOnly]
    public IamPersonContactsV22Line $line;

    #[ResponseOnly]
    public IamPersonContactsV22LiveChat $liveChat;

    #[ResponseOnly]
    public IamPersonContactsV22OpenChannel $openChannel;

    public IamPersonContactsV22Phone $phone;

    #[ResponseOnly]
    public IamPersonContactsV22Push $push;

    #[ResponseOnly]
    public IamPersonContactsV22Telegram $telegram;

    #[ResponseOnly]
    public IamPersonContactsV22TiktokBm $tiktokBm;

    #[ResponseOnly]
    public IamPersonContactsV22ViberBots $viberBots;

    #[ResponseOnly]
    public IamPersonContactsV22Webpush $webpush;

    #[ResponseOnly]
    public IamPersonContactsV22Whatsapp $whatsapp;

    #[ResponseOnly]
    public IamPersonContactsV22ZaloFollower $zaloFollower;
}
