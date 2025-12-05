<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with basic statistics.
     */
    public function index(Request $request)
    {
        // Pastikan user terautentikasi bila route tidak memakai middleware
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $totalUsers = Schema::hasTable('users') ? DB::table('users')->count() : 0;
        $totalProducts = Schema::hasTable('products') ? DB::table('products')->count() : 0;
        $totalStock = null;
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'stock')) {
            $totalStock = DB::table('products')->sum('stock');
        }
        $products = Product::all();
        $totalValue = $products->sum(function ($product) {
        return $product->stock * $product->price;
        });


        $activityTables = ['inventory_movements', 'inventories', 'transactions', 'logs', 'checkins', 'checkouts'];
        $activityTable = null;
        foreach ($activityTables as $t) {
            if (Schema::hasTable($t)) {
                $activityTable = $t;
                break;
            }
        }

        $recentActivities = collect();
        if ($activityTable) {
            // If the table is checkins / checkouts we want consistent fields so the view
            // can display 'action', 'product_name' and 'qty' regardless of the origin.
            if (Schema::hasTable('products') && (Schema::hasTable('checkins') || Schema::hasTable('checkouts'))) {
                // fetch from both checkins and checkouts (if exist) and merge
                $rows = collect();

                if (Schema::hasTable('checkins')) {
                    $inRows = DB::table('checkins')
                        ->leftJoin('products', 'checkins.product_id', '=', 'products.id')
                        ->select('checkins.id', 'checkins.created_at', DB::raw('checkins.quantity as qty'), 'products.name as product_name')
                        ->get()
                        ->map(function ($row) {
                            return (object) [
                                'id' => $row->id,
                                'created_at' => $row->created_at,
                                'qty' => $row->qty,
                                'product_name' => $row->product_name ?? '-',
                                'action' => 'Check-in',
                            ];
                        });

                    $rows = $rows->merge($inRows);
                }

                if (Schema::hasTable('checkouts')) {
                    $outRows = DB::table('checkouts')
                        ->leftJoin('products', 'checkouts.product_id', '=', 'products.id')
                        ->select('checkouts.id', 'checkouts.created_at', DB::raw('checkouts.quantity as qty'), 'products.name as product_name')
                        ->get()
                        ->map(function ($row) {
                            return (object) [
                                'id' => $row->id,
                                'created_at' => $row->created_at,
                                'qty' => $row->qty,
                                'product_name' => $row->product_name ?? '-',
                                'action' => 'Check-out',
                            ];
                        });

                    $rows = $rows->merge($outRows);
                }

                // sort by created_at desc and limit
                $recentActivities = $rows->sortByDesc('created_at')->values()->take(10);
            } else {
                // Generic fallback: return rows as-is
                $recentActivities = DB::table($activityTable)
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get();
            }
        }

        return view('dashboard', [
            'user' => Auth::user(),
            'totalUsers' => $totalUsers,
            'totalProducts' => $totalProducts,
            'totalStock' => $totalStock,
            'recentActivities' => $recentActivities,
            'totalValue' => $totalValue
        ]);
    }
}
