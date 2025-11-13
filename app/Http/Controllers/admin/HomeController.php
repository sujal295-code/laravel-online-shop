<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\TempImage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function index()
    {
        // ===== Dashboard Stats =====
        $totalOrders     = Order::where('status', '!=', 'cancelled')->count();
        $totalProducts   = Product::count();
        $totalCustomers  = User::where('role', 1)->count();
        $totalRevenue    = Order::where('status', '!=', 'cancelled')->sum('grand_total');

        // ===== Revenue for Current Month =====
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();

        $revenueThisMonth = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('grand_total');

        // ===== Revenue for Last Month =====
        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd   = Carbon::now()->subMonth()->endOfMonth();
        $lastMonthName  = Carbon::now()->subMonth()->format('M');

        $revenueLastMonth = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->sum('grand_total');

        // ===== Revenue for Last 30 Days =====
        $currentDate = Carbon::now()->endOfDay();
        $lastThirtyDays = Carbon::now()->subDays(30)->startOfDay();

        $revenueLastThirtyDays = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$lastThirtyDays, $currentDate])
            ->sum('grand_total');

        // ===== Clean Temporary Images (Older Than 1 Day) =====
        $this->cleanOldTempImages();

        // ===== Return Dashboard View =====
        return view('admin.dashboard', [
            'totalOrders'           => $totalOrders,
            'totalProducts'         => $totalProducts,
            'totalCustomers'        => $totalCustomers,
            'totalRevenue'          => $totalRevenue,
            'revenueThisMonth'      => $revenueThisMonth,
            'revenueLastMonth'      => $revenueLastMonth,
            'revenueLastThirtyDays' => $revenueLastThirtyDays,
            'lastMonthName'         => $lastMonthName,
        ]);
    }

    /**
     * Delete temporary images older than 1 day from /public/temp directories.
     */
    private function cleanOldTempImages()
    {
        $dayBefore = Carbon::now()->subDay();
        $tempImages = TempImage::where('created_at', '<=', $dayBefore)->get();

        foreach ($tempImages as $tempImage) {
            $mainPath  = public_path('temp/' . $tempImage->name);
            $thumbPath = public_path('temp/thumb/' . $tempImage->name);

            if (File::exists($mainPath)) {
                File::delete($mainPath);
            }

            if (File::exists($thumbPath)) {
                File::delete($thumbPath);
            }

            // Delete DB record after removing files
            $tempImage->delete();
        }
    }

    /**
     * Logout Admin
     */
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
