<?php


class CPushClient extends CIBlockRepository
{
    const IBLOCK_ID = 13;

    protected static $instance = null;
    private $firebaseToken = 'AAAATWuiK-M:APA91bGIcns7FxaeJPJTI7qC4A7TvWaN-_mKXGj-cdWrKtcAVDvt7alnEwcq5RyWx9RjDiet78SWEB7TbMmdzXoI8iFWD7rNXjsC0z-B65PlFpxKeSHLi19p3AGROdhqsymyrpIluSH7';

    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * ѕолучает токен пользовател€ по ID
     * @param $userID
     * @return array
     */
    public function getUserToken($userID)
    {
        $dbResult = \Bitrix\Sale\Order::getList([
            'select' => ['USER_ID'],
            'filter' => [
                'USER_ID' => $userID,
                '!COMMENTS' => false,
            ],
            'order' => ['ID' => 'DESC']
        ]);
        $arResult = $dbResult->fetch();
        return $arResult['COMMENTS'];
    }

    public function searchUserByToken($token)
    {
        $arResult = [];
        $dbResult = \Bitrix\Sale\Order::getList([
            'select' => ['USER_ID'],
            'filter' => [
                'COMMENTS' => $token,
            ],
            'order' => ['ID' => 'DESC']
        ]);

        if ($res = $dbResult->fetch()) {
            $arResult = CUserHelper::getInstance()->getUserData($res['USER_ID']);
        }
        return $arResult;
    }

    public function subscribeForPush($token, $deviceType, $location)
    {
        if ($deviceType == 'android') {
            $deviceSection = 170; // ID раздела "android"
            $deviceUser = 34;
        } elseif ($deviceType == 'ios') {
            $deviceSection = 169; // ID раздела "ios"
            $deviceUser = 35;
        } else {
            $deviceSection = 222;
            $deviceUser = 260;
        }
        return $this->addElement([
            "MODIFIED_BY"    => $deviceUser,
            "IBLOCK_SECTION_ID" => $deviceSection,
            "IBLOCK_ID"      => 13,
            "NAME"           => 'firebase',
            "ACTIVE"         => 'Y',
            "DETAIL_TEXT"    => $token,
            "PROPERTY_VALUES" => [89 => $location]
        ]);
    }
}