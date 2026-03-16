<?php
# +----------------------------------------------------------------------
# | Author:Stark
# +----------------------------------------------------------------------
# | Date:2024/09/16
# +----------------------------------------------------------------------
# | Desc:  后台用户相关控制器
# +----------------------------------------------------------------------
namespace app\admin\controller;

use app\admin\validate\LoginValidate;
use app\BaseController;
use app\common\library\JwtAuth\JwtAuth;
use app\common\library\sms\AliSms;
use app\common\service\RbacService;
use app\common\service\AuthService;
use think\cache\driver\Redis;
use think\response\Json;
use think\Controller;

class Login extends BaseController
{
    protected int $successCode = 200;
    protected string $successMessage = '操作成功';

    public function auth(): Json
    {
        $account = $this->request->post('username', '', 'trim');
        $password = $this->request->post('password', '', 'trim');
        $validate = new LoginValidate();
        $params = [
            'admin_account' => $account,
            'admin_password' => $password,
        ];
        if (!$validate->check($params)) {
            return show(config('status.empty.code'), $validate->getError());
        }
        if (!isMobile($account)) {
            $code = config('status.mobileFormatError.code');
            $message = config('status.mobileFormatError.message');
            return show($code, $message);
        }

        $authService = new AuthService();
        $adminInfo = $authService->LoginAuth($account, $password);
        $token = JwtAuth::encode($adminInfo['admin_id']);
        return show($this->successCode, $this->successMessage, ['token' => $token]);
    }

    public function sendCode(): Json
    {
        $account = $this->request->param('admin_account', '', 'trim');
        if (empty($account)) {
            return show(config('status.empty.code'), config('status.empty.message'));
        }

        if (!isMobile($account)) {
            $code = config('status.mobileFormatError.code');
            $message = config('status.mobileFormatError.message');
            return show($code, $message);
        }

        $authService = new AuthService();
        $authService->getAdminDetailsByAccount($account);
        $code = getCode();
        $sendCode = AliSms::sendSmsCode($account, $code);
        $redis = new Redis(config('cache.stores.redis'));
        $codeCache = $redis->set((string)$account, $code, 180);
        if ($sendCode && $codeCache) {
            return show($this->successCode, $this->successMessage, ['code' => $code]);
        } else {
            $sendCode = config('status.sendCode.code');
            $sendMessage = config('status.sendCode.message');
            return show($sendCode, $sendMessage);
        }
    }

    public function verifyCode(): Json
    {
        $account = $this->request->param('admin_account', '', 'trim');
        $code = $this->request->param('code', '', 'trim');
        if (empty($account) || empty($code)) {
            return show(config('status.empty.code'), config('status.empty.message'));
        }

        if (!isMobile($account)) {
            $code = config('status.mobileFormatError.code');
            $message = config('status.mobileFormatError.message');
            return show($code, $message);
        }

        $authService = new AuthService();
        $adminInfo = $authService->getAdminDetailsByAccount($account);
        $redis = new Redis(config('cache.stores.redis'));
        $cacheCode = $redis->get((string)$account);
        if (empty($cacheCode)) {
            return show(config('status.codeTimeout.code'), config('status.codeTimeout.message'));
        }

        if ($code != $cacheCode) {
            return show(config('status.codeDiff.code'), config('status.codeDiff.message'));
        }

        $token = JwtAuth::encode($adminInfo['admin_id']);
        return show($this->successCode, $this->successMessage, ['accessToken' => $token]);
    }


}