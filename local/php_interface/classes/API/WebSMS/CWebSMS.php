<?php


class CWebSMS extends CApi
{
    public static function trimPhone($phone)
    {
        $phone = @ trim ($phone);
        $phone = str_replace(' ','',$phone);
        $phone = str_replace('/\s/','',$phone);
        $phone = str_replace('(','',$phone);
        $phone = str_replace(')','',$phone);
        $phone = str_replace('-','',$phone);
        $phone = str_replace('+','',$phone);
        return substr_replace($phone, '7', 0, 1);
    }

    public function isPhoneBanned($phone)
    {
        // находится ли пользователь в черном списке
        $clientPhone = self::trimPhone($phone);
        $blackListPhones = CIBlockElement::GetList([], ['IBLOCK_ID'=> 12, 'ACTIVE'=>'Y'], false, false, ['NAME']);
        while($ob = $blackListPhones->GetNextElement()) {
            $arrPhone = $ob->GetFields();
            $phone = self::trimPhone($arrPhone['NAME']);
            if ($clientPhone == $phone) return true;
        }
        return false;
    }

    public function sendMessage($phone, $msg) {
        if (!self::isPhoneBanned($phone)) {
            if (COption::GetOptionString('askaron.settings', 'UF_SMS_SERVICE') == '3') {
                $url = 'http://www.websms.ru/http_in6.asp';
                $result = self::postQuery([
                    CURLOPT_HEADER => 0,
                    CURLOPT_TIMEOUT => 10,
                    CURLOPT_RETURNTRANSFER => 1,
                    CURLOPT_POST => 1,
                    CURLOPT_POSTFIELDS => 'Http_username='.urlencode('eatonline').'&Http_password='.urlencode('anapasms').'&Phone_list='.$phone.'&Message='.urlencode($msg),
                    CURLOPT_URL => $url
                ]);
                preg_match("/message_id\s*=\s*[0-9]+/i", $result, $arr_id );
                return preg_replace("/message_id\s*=\s*/i", "", @strval($arr_id[0]) );
            } elseif (COption::GetOptionString('askaron.settings', 'UF_SMS_SERVICE') == '4') {
                reserveSentSMS($phone, $msg);
                return 1;
            }
        }
        return false;
    }
}