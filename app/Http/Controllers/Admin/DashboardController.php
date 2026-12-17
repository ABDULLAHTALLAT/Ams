<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminDashboard;

/**
 * الصفحة الرئيسية للأدمن.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class DashboardController extends Controller
{
    public function index(AdminDashboard $dash)
    {
        return view('admin.dashboard', $dash->data());
    }
}
