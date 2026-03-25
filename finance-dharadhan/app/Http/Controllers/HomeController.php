<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Setting;

class HomeController extends Controller
{
        public function index()
        {

            $loans = Loan::all();

        $hero = json_decode(Setting::where('name', 'hero_section')->value('meta'), true);
            $site = json_decode(Setting::where('name', 'site_info')->value('meta'), true);
            $footer = json_decode(Setting::where('name', 'footer_settings')->value('meta'), true);
            $emi = json_decode(Setting::where('name', 'emi_section')->value('meta'), true);
            $why = json_decode(Setting::where('name', 'why_section')->value('meta'), true);
            $about = json_decode(Setting::where('name', 'about_section')->value('meta'), true);
            $process = json_decode(Setting::where('name', 'process_section')->value('meta'), true);
            $finance = json_decode(Setting::where('name', 'finance_section')->value('meta'), true);
            $team = json_decode(Setting::where('name', 'team_section')->value('meta'), true);
             $site_info = json_decode(Setting::where('name', 'site_info')->value('meta'), true);

            $members = $team['members'] ?? [];
            $feature=$finance['features']??[];
            //  $result = $site[''];
            // print_r($members);
        // dd($site); 
    return view('index', compact('hero', 'site', 'footer', 'emi', 'why', 'about', 'process', 'finance', 'team', 'members','feature','site_info'));
        }
    
}


