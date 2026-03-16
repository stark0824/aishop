<?php
# +----------------------------------------------------------------------
# | Author:Stark
# +----------------------------------------------------------------------
# | Date:2024/09/16
# +----------------------------------------------------------------------
# | Desc:  RBAC 后台管理员相关控制器
# +----------------------------------------------------------------------
namespace app\admin\controller;

use app\admin\validate\LoginValidate;
use app\BaseController;
use app\common\library\JwtAuth\JwtAuth;
use app\common\service\AuthService;

class Auth extends BaseController {

    public function check(): \think\response\Json
    {
        $account = $this->request->post('admin_account','','trim');
        $password = $this->request->post('admin_password','','trim');
        $validate = new LoginValidate();
        $params = [
            'admin_account' => $account,
            'admin_password' => $password,
        ];

        if(!$validate->check($params)){
            return show(config('status.empty.code'),$validate->getError());
        }

        if(!isMobile($account)){
            $code = config('status.mobileFormatError.code');
            $message = config('status.mobileFormatError.message');
            return show($code,$message);
        }

        $authService = new AuthService();
        $adminInfo = $authService->LoginAuth($account, $password);
        $token = JwtAuth::encode($adminInfo['admin_id']);
        return show($this->successCode, $this->successMessage,['accessToken' => $token]);
    }
}