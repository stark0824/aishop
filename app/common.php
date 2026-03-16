<?php
# +----------------------------------------------------------------------
# | Author:Stark张宇
# +----------------------------------------------------------------------
# | Date:2026-03-14
# +----------------------------------------------------------------------
# | Desc: common.php
# +----------------------------------------------------------------------

use think\facade\Env;

if (!function_exists('show')) {
    function show($status, $message = '', $data = []): \think\response\Json
    {
        return json(['status' => $status, 'message' => $message, 'data' => $data]);
    }
}

if (!function_exists('show_exit')) {
    function show_exit($status, $message = '', $data = []): \think\response\Json
    {
        $result = ['status' => $status, 'message' => $message, 'data' => $data];
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

if (!function_exists('getCode')) {
    function getCode(): int
    {
        return rand(100000, 999999);
    }
}

if (!function_exists('passportEncrypt')) {
    function passportEncrypt($txt, $key = 'stark-server@2024@#$!'): string
    {
        $txt = 'yy-依加衣-' . time() . '-' . $txt;
        srand((double)microtime() * 1000000);
        $encrypt_key = md5(rand(0, 32000));
        // 变量初始化
        $ctr = 0;
        $tmp = '';
        for ($i = 0; $i < strlen($txt); $i++) {
            $ctr = $ctr == strlen($encrypt_key) ? 0 : $ctr;
            $tmp .= $encrypt_key[$ctr] . ($txt[$i] ^ $encrypt_key[$ctr++]);
        }
        return base64_encode(passportKey($tmp, $key));
    }
}

if (!function_exists('passportKey')) {
    function passportKey($txt, $encrypt_key): string
    {
        $encrypt_key = md5($encrypt_key);
        $ctr = 0;
        $tmp = '';
        for ($i = 0; $i < strlen($txt); $i++) {
            $ctr = $ctr == strlen($encrypt_key) ? 0 : $ctr;
            $tmp .= $txt[$i] ^ $encrypt_key[$ctr++];
        }
        return $tmp;
    }
}

if (!function_exists('passportDecrypt')) {
    function passportDecrypt($txt, $key = 'stark-server@2024@#$!')
    {
        $txt = str_replace(' ', '+', $txt);
        $txt = passportKey(base64_decode($txt), $key);
        $tmp = '';
        for ($i = 0; $i < strlen($txt); $i++) {
            if (!isset($txt[$i]) || !isset($txt[$i + 1])) {
                return 0;
            } else {
                $tmp .= $txt[$i] ^ $txt[++$i];
            }
        }
        $tmp = explode('-', $tmp);
        $tmp[3] = $tmp[3] ?? 0;
        return $tmp[3];
    }
}

if (!function_exists('isIdCard')) {
    function isIdCard($idCard = ''): bool
    {
        $idCard = trim($idCard);
        if ($idCard == '') {
            return false;
        }
        //身份证号只能是15位或18位
        $id_card_len = strlen($idCard);
        if ($id_card_len != 15 && $id_card_len != 18) {
            return false;
        }
        //省份编码
        $province_code = array(
            11, 12, 13, 14, 15, 21, 22, 23, 31, 32, 33, 34, 35, 36, 37, 41, 42, 43, 44, 45, 46, 50, 51, 52, 53, 54, 61, 62, 63, 64, 65, 71, 81, 82
        );
        $id_card_province = substr($idCard, 0, 2);
        if (!in_array($id_card_province, $province_code)) {
            return false;
        }
        //18位身份证号验证
        if ($id_card_len == 18) {
            $body = substr($idCard, 0, 17);  //本体码
            $verify = $idCard[17];  //校验码
            $factor = array(7, 9, 10, 5, 8, 4, 2, 1, 6, 3, 7, 9, 10, 5, 8, 4, 2);  // 加权因子
            $code_list = array('1', '0', 'X', '9', '8', '7', '6', '5', '4', '3', '2');  // 校验码
            //校验码验证
            $total = 0;
            for ($i = 0; $i < 17; $i++) {
                $total += $body[$i] * $factor[$i];
            }
            if (strtolower($code_list[$total % 11]) != strtolower($verify)) {
                return false;
            }
        }
        return true;
    }
}


if (!function_exists('isMobile')) {
    function isMobile($mobile): bool
    {
        $pattern = "/^1[0-9]{10}$/";
        return (bool)preg_match($pattern, $mobile);
    }
}
if (!function_exists('isTel')) {
    function isTel($phone): bool
    {
        $pattern = "/^([0-9]{3,4}-)?[0-9]{7,8}$/";
        return (bool)preg_match($pattern, $phone);
    }
}
if (!function_exists('isEmail')) {
    function isEmail($email): bool
    {
        $pattern = "/^([0-9A-Za-z\-_.]+)@([0-9a-z]+\.[a-z]{2,3}(\.[a-z]{2})?)$/i";
        return (bool)preg_match($pattern, $email);
    }
}

if (!function_exists('arraysEqual')) {
    function arraysEqual($array1, $array2): bool
    {
        if (count($array1)!== count($array2)) {
            return false;
        }
        foreach ($array1 as $key => $value) {
            if (!isset($array2[$key]) || $array2[$key]!== $value) {
                return false;
            }
        }
        return true;
    }
}

if (!function_exists('getBirthAndGender')) {
    function getBirthAndGender($idcard = ''): array
    {
        $result = [
            'birth' => '',
            'gender' => '',
        ];
        if (empty($idcard)) return $result;
        $birth = substr($idcard, 6, 8);
        $gender = (substr($idcard, 16, 1) % 2) == 0 ? 2 : 1;
        return [
            'birth' => $birth,
            'gender' => $gender,
        ];
    }
}

if (!function_exists('getPasswordEncrypt')) {
    function getPasswordEncrypt($password = ''): string
    {
        $salt = Env::get("Salt.password_salt");
        if (empty($password)) {
            $password = Env::get("Salt.default_password");
        }
        return md5(md5($password . $salt));
    }
}