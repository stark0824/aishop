<?php
# +----------------------------------------------------------------------
# | Author:Stark
# +----------------------------------------------------------------------
# | Date:2024/09/05
# +----------------------------------------------------------------------
# | Desc: Http交互捕捉异常控制器
# +----------------------------------------------------------------------
namespace app\admin\exception;

use think\exception\Handle;
use think\Response;
use Throwable;
use think\facade\Log;

class Http extends Handle {
    private int $statusCode = 500;
    public function render($request, Throwable $e): Response
    {

        $httpStatusCode = $e->getCode();
        $message = $e->getMessage();
        Log::error('错误信息：'.$message.' 文件位置'.$e->getFile().$e->getLine());
        if(method_exists($e, 'getStatusCode')){
            $httpStatusCode = $e->getStatusCode();
        }

        if($e->getMessage() == 'Expired token'){
            $message = config('status.tokenTimeout.message');
            $httpStatusCode = config('status.tokenTimeout.code');
        }
        return show($httpStatusCode, $message);
    }
}