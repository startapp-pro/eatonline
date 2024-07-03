<?
function SiteVerify($url)
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_TIMEOUT, 15);
    curl_setopt($curl, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/55.0.2883.87 Safari/537.36");
    $curlData = curl_exec($curl);
    curl_close($curl);
    return $curlData;
}

if($_SERVER["REQUEST_METHOD"] == "POST")
{
  $recaptcha=$_POST['g-recaptcha-response'];
    if(!empty($recaptcha))
    {
 
        $google_url="https://www.google.com/recaptcha/api/siteverify";
        $secret='6LdraaQUAAAAAB5fzWLl7yqN7LicbhU51A5Scfn_';
        $ip=$_SERVER['REMOTE_ADDR'];
        $url=$google_url."?secret=".$secret."&response=".$recaptcha."&remoteip=".$ip;
        $res=SiteVerify($url);
        $res= json_decode($res, true);
 
    //var_dump($res);
        if($res['success'])
        {
            $msg = $_POST["name_support"] . "\r\n" . $_POST["email_support"] ."\r\n ___________ \r\n".$_POST["text_support"];
            mail("support@cosget.com", "Обращение в поддержку", $msg, "From: bitrix@cosget.com", 'Content-Type: text/plain;charset=UTF-8');           
            echo "Обращение успешно отправлено";
        }
        else
        {
                    
        }
 
    }
    else
    {        
        echo "Не введена Captcha";
    }
 
}
 