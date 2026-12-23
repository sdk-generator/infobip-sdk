<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    IamPersonContactsV2AppleBusinessChat, IamPersonContactsV2Email, IamPersonContactsV2Facebook,
    IamPersonContactsV2Instagram, IamPersonContactsV2InstagramDm, IamPersonContactsV2KakaoSangdam,
    IamPersonContactsV2KakaoTalk, IamPersonContactsV2Line, IamPersonContactsV2LiveChat, IamPersonContactsV2OpenChannel,
    IamPersonContactsV2Phone, IamPersonContactsV2Push, IamPersonContactsV2Telegram, IamPersonContactsV2TiktokBm,
    IamPersonContactsV2Twitter, IamPersonContactsV2ViberBots, IamPersonContactsV2Webpush, IamPersonContactsV2Whatsapp,
    IamPersonContactsV2ZaloFollower
};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class IamPersonContactsV2 extends DTO
{
    #[ResponseOnly]
    public IamPersonContactsV2AppleBusinessChat $appleBusinessChat;

    public IamPersonContactsV2Email $email;

    #[ResponseOnly]
    public IamPersonContactsV2Facebook $facebook;

    #[ResponseOnly]
    public IamPersonContactsV2Instagram $instagram;

    #[ResponseOnly]
    public IamPersonContactsV2InstagramDm $instagramDm;

    #[ResponseOnly]
    public IamPersonContactsV2KakaoSangdam $kakaoSangdam;

    #[ResponseOnly]
    public IamPersonContactsV2KakaoTalk $kakaoTalk;

    #[ResponseOnly]
    public IamPersonContactsV2Line $line;

    #[ResponseOnly]
    public IamPersonContactsV2LiveChat $liveChat;

    #[ResponseOnly]
    public IamPersonContactsV2OpenChannel $openChannel;

    public IamPersonContactsV2Phone $phone;

    #[ResponseOnly]
    public IamPersonContactsV2Push $push;

    #[ResponseOnly]
    public IamPersonContactsV2Telegram $telegram;

    #[ResponseOnly]
    public IamPersonContactsV2TiktokBm $tiktokBm;

    #[ResponseOnly]
    public IamPersonContactsV2Twitter $twitter;

    #[ResponseOnly]
    public IamPersonContactsV2ViberBots $viberBots;

    #[ResponseOnly]
    public IamPersonContactsV2Webpush $webpush;

    #[ResponseOnly]
    public IamPersonContactsV2Whatsapp $whatsapp;

    #[ResponseOnly]
    public IamPersonContactsV2ZaloFollower $zaloFollower;
}
