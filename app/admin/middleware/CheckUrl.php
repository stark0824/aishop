<?php
# +----------------------------------------------------------------------
# | Author:Stark
# +----------------------------------------------------------------------
# | Date:2024/09/05
# +----------------------------------------------------------------------
# | Desc: 中间件校验 URL\ Method 合法性
# +----------------------------------------------------------------------
declare (strict_types = 1);

namespace app\admin\middleware;
use think\Response;

class CheckUrl {
    public function handle($request, \Closure $next){
        $urlConfig = config('url');
        $urlKeys = array_keys($urlConfig);
        $currentUrl = ltrim($request->baseUrl(),'/');
        if(!in_array($currentUrl,$urlKeys,true)){
            $code = config('status.bad.code');
            $message = config('status.bad.message');
            return show($code,$message);
        }
        if(strtoupper($urlConfig[$currentUrl]) !== $request->method()) {
            $code = config('status.methodNotAllowed.code');
            $message = config('status.methodNotAllowed.message');
            return show($code,$message);
        }
        return $next($request);
    }

    /**
     * 中间件结束调度
     * @param Response $res
     * @return void
     */
    public function end(Response $res){
    }
}
