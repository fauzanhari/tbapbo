<?php

namespace App\Controllers;

class FeatureDisabled extends BaseController
{
    public function index()
    {
        if (logged_in() && in_groups(['Admin', 'Petugas'])) {
            return redirect()->to(base_url('dashboard'));
        }

        return redirect()->to(base_url('/'));
    }
}
