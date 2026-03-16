<?php
# +----------------------------------------------------------------------
# | Author:Stark
# +----------------------------------------------------------------------
# | Date:2024/09/16
# +----------------------------------------------------------------------
# | Desc: 后台用户验证类
# +----------------------------------------------------------------------
namespace app\admin\validate;

use think\Validate;

class AdminAddValidate extends Validate
{
    protected $rule = [
        'admin_name'  =>  'require',
        'admin_account' =>  'require',
        'department_id' =>  'require',
        'role_ids.*' => 'number',
        'admin_position' =>  'require',
        'admin_idcard' =>  'require',
    ];

    protected $message = [
        'admin_name' => '用户名为必填项,不能为空',
        'admin_account' => '账号为必填项,不能为空',
        'department_id' => '部门为必填项,不能为空',
        'role_ids.require' => '角色为必填项,不能为空',
        'admin_position' => '职位为必填项,不能为空',
        'admin_idcard' => '身份证号码为必填项,不能为空',
    ];

}

