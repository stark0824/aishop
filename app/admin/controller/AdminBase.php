<?php
# +----------------------------------------------------------------------
# | Author:Stark
# +----------------------------------------------------------------------
# | Date:2024/09/16
# +----------------------------------------------------------------------
# | Desc:  RBAC 管理员信息登录基类
# +----------------------------------------------------------------------
namespace app\admin\controller;

use app\BaseController;
use app\common\library\JwtAuth\JwtAuth;
use app\common\service\AdminService;
use app\common\service\RbacService;

class AdminBase extends BaseController
{
    protected int $successCode = 200;
    protected string $successMessage = '操作成功';

    protected int $errorCode = 503;
    protected string $errorMessage = '操作失败';
    protected array $adminInfo = [];
    protected int $adminId = 0;
    public function initialize()
    {
        parent::initialize();
        if (empty($this->adminInfo)) {
            $jwtToken = $this->request->header('Access-Token');
            if(!empty($jwtToken)){
                $jwtInfo = JwtAuth::decode($jwtToken); // 使用JWT解密Token
                if (isset($jwtInfo) && intval($jwtInfo->admin_id) > 0) {
                    $rbacService = new RbacService();
                    $adminInfo = $rbacService->getAdminDetailsById($jwtInfo->admin_id);
                    if (!empty($adminInfo)) {
                        unset($adminInfo['password']);
                        unset($adminInfo['public_openid']);
                        unset($adminInfo['create_time']);
                        unset($adminInfo['update_time']);
                        $this->adminInfo = $adminInfo;
                        $this->adminId = (int)$adminInfo['admin_id'];
                    }
                }
            }
        }
    }

    protected function checkHttpMethod(string $httpMethod = 'GET')
    {
        $httpMethodCode = config('status.forbidden.code');
        $httpMethodMessage = config('status.forbidden.message');
        switch ($httpMethod) {
            case 'GET':
                if (!$this->request->isGet()) {
                    show_exit($httpMethodCode, $httpMethodMessage);
                }
                break;
            case 'POST':
                if (!$this->request->isPost()) {
                    show_exit($httpMethodCode, $httpMethodMessage);
                }
                break;
            case 'PUT':
                if (!$this->request->isPut()) {
                    show_exit($httpMethodCode, $httpMethodMessage);
                }
                break;
            case 'DELETE':
                if (!$this->request->isDelete()) {
                    show_exit($httpMethodCode, $httpMethodMessage);
                }
                break;
        }
    }

    protected function checkHttpParamsEmpty($params = [])
    {
        $httpParamsCode = config('status.empty.code');
        $httpParamsMessage = config('status.empty.message');
        if (empty($params)) {
            show_exit($httpParamsCode, $httpParamsMessage);
        }
    }

}