<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Communication\Resource1\Flows\ByCampaignId\Participants\Post;

use \InfobipSDK\Collections\Communication\Resource1\Flows\ByCampaignId\Participants\Post\{
    CommonPushContactArray, IamEmailContactV2Array, IamOttContactV2Array, IamPhoneContactV2Array, IamPushContactV2Array
};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class IamPersonContactsV2 extends DTO
{
    #[ResponseOnly]
    public IamOttContactV2Array $appleBusinessChat;

    public IamEmailContactV2Array $email;

    #[ResponseOnly]
    public IamOttContactV2Array $facebook;

    #[ResponseOnly]
    public IamOttContactV2Array $instagram;

    #[ResponseOnly]
    public IamOttContactV2Array $instagramDm;

    #[ResponseOnly]
    public IamOttContactV2Array $kakaoSangdam;

    #[ResponseOnly]
    public IamOttContactV2Array $kakaoTalk;

    #[ResponseOnly]
    public IamOttContactV2Array $line;

    #[ResponseOnly]
    public IamOttContactV2Array $liveChat;

    #[ResponseOnly]
    public IamOttContactV2Array $openChannel;

    public IamPhoneContactV2Array $phone;

    #[ResponseOnly]
    public IamPushContactV2Array $push;

    #[ResponseOnly]
    public IamOttContactV2Array $telegram;

    #[ResponseOnly]
    public IamOttContactV2Array $tiktokBm;

    #[ResponseOnly]
    public IamOttContactV2Array $viberBots;

    #[ResponseOnly]
    public CommonPushContactArray $webpush;

    #[ResponseOnly]
    public IamOttContactV2Array $whatsapp;

    #[ResponseOnly]
    public IamOttContactV2Array $zaloFollower;
}
