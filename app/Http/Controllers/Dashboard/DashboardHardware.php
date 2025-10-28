<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Hardware;
use App\Models\Software;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardHardware extends Controller
{
    public function index()
    {
        $userId = Auth()->user()->id;
        $roleId = Auth()->user()->role_id;
        
        // user
        if($roleId == 1){
            // hardwares
            $hardwares = Hardware::with('user', 'departemen')
                                ->where('user_id', '=', $userId);
            $total_hardware = Hardware::with('user', 'departemen')
                                        ->where('user_id', '=', $userId)
                                        ->count();
            // softwares
            $softwares = Software::with('user', 'departemen')
                                ->where('user_id', '=', $userId);
            $total_software = Software::with('user', 'departemen')
                                        ->where('user_id', '=', $userId)
                                        ->count();
        }

        // admin
        if($roleId = 2){
            // hardwares
            $hardwares = Hardware::with('user', 'departemen');
            $total_hardware = Hardware::with('user', 'departemen')->count();

            // softwares
            $softwares = Software::with('user', 'departemen');
            $total_software = Software::with('user', 'departemen')->count();
        }

        $hardwares = $hardwares->orderBy('id')->paginate(8); 

        $softwares = $softwares->orderBy('id')->paginate(8); 

        return view('dashboard.dashboard_hardware', compact('hardwares', 'softwares', 'total_hardware', 'total_software'));
    }
}
