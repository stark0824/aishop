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

class MenuAddValidate extends Validate
{
    protected $rule = [
        'node_name'  =>  'require',
        'node_route' =>  'require',
        'node_type' =>  'require',
        'node_show' =>  'require',
        'organ_id' =>  'require',
    ];

    protected $message = [
        'node_name'  =>  '节点名称不能为空',
        'node_route' =>  '节点路由不能为空',
        'node_type' =>  '节点类型不能为空',
        'organ_id' =>  '所属机构不能为空',
        'node_show' => '是否展示不能为空'
    ];
}