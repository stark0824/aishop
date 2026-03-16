<?php
# +----------------------------------------------------------------------
# | Author:Stark
# +----------------------------------------------------------------------
# | Date:2024/09/16
# +----------------------------------------------------------------------
# | Desc: 验证类
# +----------------------------------------------------------------------
namespace app\admin\validate;

use think\Validate;

class LoginValidate extends Validate
{
    protected $rule = [
        'admin_account'  =>  'require',
        'admin_password' =>  'require',
    ];

    protected $message = [
        'admin_account' => '用户名为必须',
        'admin_password' => '密码为必须',
    ];

}