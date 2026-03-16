<?php
# +----------------------------------------------------------------------
# | Author:Stark张宇
# +----------------------------------------------------------------------
# | Date:2026-03-14
# +----------------------------------------------------------------------
# | Desc: status.php Http状态码配置文件
# +----------------------------------------------------------------------

//1xx（信息性状态码）
//2xx（成功状态码）
//3xx（重定向状态码）
//4xx（客户端错误状态码）
//5xx（服务器错误状态码）
return [
    //公共状态
    //Http Request Method 信息头不正确
    'success' => [
        'code' => 200,
        'message' => '操作成功',
    ],
    'bad'=> [
        'code' => 400,
        'message' => '请求不合法，被服务器拒绝',
    ],
    'forbidden' => [
        'code' => 403,
        'message' => '权限不足，被服务器拒绝',
    ],

    'empty' => [
        'code' => 404,
        'message' => 'Http请求参数不能为空',
    ],
    'methodNotAllowed' => [
        'code' => 405,
        'message' => 'Http请求方法不合法，服务器拒绝',
    ],
    'error' => [
        'code' => 415,
        'message' => 'Http请求参数不合法',
    ],
    'upload' => [
        'code' => 422,
        'message' => '上传文档文件不合法,请稍后重试',
    ],

    'server' => [
        'code' => 500,
        'message' => '服务器内部资源不可用'
    ],

    //公共格式错误 从600开始
    'idCardFormatError' => [
        'code' => 600,
        'message' => '身份证号码格式错误，请检查后重新提交',
    ],
    'mobileFormatError' => [
        'code' => 602,
        'message' => '手机号码格式错误，请检查后重新提交',
    ],


    //用户验证信息相关
    'accountEmpty' => [
        'code' => 1001,
        'message' => '后台用户账号不能为空',
    ],
    'passwordEmpty' => [
        'code' => 1002,
        'message' => '后台用户密码不能为空',
    ],
    'adminEmpty' => [
        'code' => 1003,
        'message' => '后台用户不存在或已删除',
    ],
    'passwordError' => [
        'code' => 1004,
        'message' => '后台用户密码不正确',
    ],
    'notLogged' => [
        'code' => 1005,
        'message' => '后台用户未登录',
    ],
    'sendCode' => [
        'code' => 1006,
        'message' => '验证码发送失败，请联系客服',
    ],
    'codeDiff' => [
        'code' => 1007,
        'message' => '用户验证码不正确,请重试',
    ],
    'tokenTimeout' => [
        'code' => 1008,
        'message' => '后台用户登录已过期,请重新登录',
    ],
    'adminAbsent' => [
        'code' => 1009,
        'message' => '后台用户已停用或已删除',
    ],
    'codeTimeout' => [
        'code' => 1010,
        'message' => '验证码不存在或已超时',
    ],
    'notAuth' => [
        'code' => 1011,
        'message' => '后台用户不存在或已退出登录',
    ],
    'addAdminError' => [
        'code' => 1012,
        'message' => '添加后台用户失败,请稍后重试',
    ],
    'addAdminExist' => [
        'code' => 1013,
        'message' => '该用户信息已存在,不能重复添加',
    ],
    'adminStatusError' => [
        'code' => 1014,
        'message' => '后台用户操作类型不正确，请稍后重试',
    ],
    'setStatus' => [
        'code' => 1015,
        'message' => '后台用户类型已{STATUS_NAME},不能重复操作',
    ],
    'editAdminError' => [
        'code' => 1016,
        'message' => '编辑后台用户失败,请稍后重试',
    ],
    'passwordDiff' => [
        'code' => 1017,
        'message' => '输入的密码不一致,请稍后重试',
    ],
    'setStatusError' => [
        'code' => 1018,
        'message' => '先更换用户-{ADMIN_NAME}-部门负责人身份,在进行{STATUS_NAME}操作',
    ],

    //组织架构、权限相关
    'exist' => [
        'code' => 2001,
        'message' => '角色名称已存在',
    ],
    'roleError' => [
        'code' => 2002,
        'message' => '新增角色失败,请稍后重试',
    ],
    'roleEmpty' => [
        'code' => 2003,
        'message' => '角色不存在或已删除,请稍后重试',
    ],
    'roleRepeat' => [
        'code' => 2004,
        'message' => '角色已存在,不能重复添加',
    ],
    'regionLevel' => [
        'code' => 2005,
        'message' => '地区等级参数错误,请稍后重试',
    ],
    'regionParent' => [
        'code' => 2006,
        'message' => '非一级地区等级,父级参数不能为空',
    ],
    'regionError' => [
        'code' => 2007,
        'message' => '父级参数不正确，请检查后重试',
    ],
    'nodeExist' => [
        'code' => 2008,
        'message' => '节点名称已存在,不能重复提交',
    ],
    'nodeAdd' => [
        'code' => 2009,
        'message' => '新增节点失败,请稍后重试',
    ],
    'departmentExist' => [
        'code' => 2010,
        'message' => '部门名称已存在,不能重复提交',
    ],
    'departmentAdd' => [
        'code' => 2011,
        'message' => '新增部门失败,请稍后重试',
    ],
    'nodeEmpty' => [
        'code' => 2012,
        'message' => '菜单节点不存在或已删除',
    ],
    'nodeEdit' => [
        'code' => 2013,
        'message' => '编辑节点失败,请稍后重试',
    ],
    'departmentEmpty' => [
        'code' => 2014,
        'message' => '部门不存在或已删除,请稍后重试',
    ],
    'departmentDel' => [
        'code' => 2015,
        'message' => '请先移动部门中后台用户,在进行删除操作',
    ],
    'roleParams' => [
        'code' => 2016,
        'message' => '角色请求参数数据结构不正确,请稍后重试'
    ],
    'roleCounts' => [
        'code' => 2017,
        'message' => '角色中含有不存在或已删除数据,请稍后重试'
    ],
    'departmentEdit' => [
        'code' => 2018,
        'message' => '部门修改失败,请稍后重试',
    ],
    'menuCounts' => [
        'code' => 2019,
        'message' => '节点中含有不存在或已删除数据,请稍后重试'
    ],
];