<?php
# +----------------------------------------------------------------------
# | Author:Stark
# +----------------------------------------------------------------------
# | Date:2024/09/05
# +----------------------------------------------------------------------
# | Desc: 后台用户身份验证中间件的具体逻辑
# +----------------------------------------------------------------------
declare (strict_types=1);

namespace app\admin\middleware;

use app\common\library\JwtAuth\JwtAuth;
use app\common\service\RbacService;
use Closure;
use think\cache\driver\Redis;
use think\Response;

class Auth
{
    public array $noLogin = [
        '/admin/login/auth',
    ];

    public function handle($request, Closure $next)
    {
        $urlPath = $request->baseUrl();
        $jwtToken = request()->header('Access-Token');

        if (strpos($urlPath, 'login') !== false) {
            return $next($request);
        }

        if (empty($jwtToken) && !in_array($urlPath, $this->noLogin, true)) {
            $notLoggedCode = config('status.notLogged.code');
            $notLoggedMessage = config('status.notLogged.message');
            return show($notLoggedCode, $notLoggedMessage);
        }

        if (!empty($jwtToken)) {
            $jwtInfo = JwtAuth::decode($jwtToken); // 使用JWT解密Token
            $adminId = $jwtInfo->admin_id;
            $token = config('prefix.auth');
            $redis = new Redis(config('cache.stores.redis'));
            $cacheToken = $redis->get($token . $adminId);
            if (empty($jwtInfo->admin_id) || empty($cacheToken)) {
                $authCode = config('status.notAuth.code');
                $authMessage = config('status.notAuth.message');
                return show_exit($authCode, $authMessage);
            }

            if (intval($jwtInfo->admin_id) > 0) {
                $rbacService = new RbacService();
                $admin_info = $rbacService->getAdminDetailsById($jwtInfo->admin_id);
                if (empty($admin_info)) {
                    $absentCode = config('status.adminAbsent.code');
                    $absentMessage = config('status.adminAbsent.message');
                    return show($absentCode, $absentMessage);
                }
            }
        }
        return $next($request);
    }

    /**
     * 中间件结束调度
     * @param Response $res
     * @return void
     */
    public function end(Response $res)
    {
    }
}
