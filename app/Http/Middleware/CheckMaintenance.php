<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // Lấy giá trị từ bảng system_settings
        $isMaintenance = \App\Models\Admin\SystemSetting::getValue('is_maintenance', '0');

        // Nếu ĐANG bảo trì VÀ KHÔNG PHẢI trang admin
        if ($isMaintenance === '1' && !$request->is('admin*')) {
            $message = \App\Models\Admin\SystemSetting::getValue('maintenance_message', 'Hệ thống đang bảo trì. Vui lòng quay lại sau.');

            // Trả về một trang thông báo đơn giản
            return response()->view('maintenance', ['message' => $message], 503);
        }

        return $next($request);
    }
}
