<?php

namespace App\Controllers;

use App\Models\AccreditationCycleModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $cycleModel = new AccreditationCycleModel();

        $data = [
            'title'          => 'Dashboard SIAPS IAPS 4.0',
            'total_cycles'   => $cycleModel->countAllResults(),
            'active_cycles'  => $cycleModel->where('cycle_status', 'ACTIVE')->countAllResults(),
            'total_lkps'     => $db->table('lkps_entries')->countAllResults(),
            'total_led'      => $db->table('led_contents')->countAllResults(),
            'total_elements' => $db->table('instrument_elements')->countAllResults(),
        ];

        return view('dashboard/index', $data);
    }
}
