<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;


class SettingController extends Controller
{
    // public function index()
    // {
    //     $settings = Setting::where('name', 'site_info')->first();
    //     return view('admin.site-settings', compact('settings'));
    // }
public function updateSiteInfo(Request $request) 
{
    // dd($request->all());
    $setting = Setting::firstOrCreate(
        ['name' => 'site_info'],
        ['meta' => json_encode([])]
    );

    $meta = json_decode($setting->meta, true) ?? [];
    $meta['heading'] = $request->heading;
    $meta['description'] = $request->description;
    $meta['menu'] = $request->menu;
    $meta['button1_text'] = $request->button1_text ?? 'Get Started Today';
    $meta['button1_url'] = $request->button1_url ?? '#';
    $meta['button2_text'] = $request->button2_text ?? 'Calculate EMI';
    $meta['button2_url'] = $request->button2_url ?? '#';

 $formatMenu = function ($data) {
        $result = [];
        if (!empty($data) && isset($data['title']) && is_array($data['title'])) {
            foreach ($data['title'] as $key => $title) {
                $title = trim($title);
                $url   = $data['url'][$key] ?? '#';
                if ($title !== '') {
                    $result[] = [
                        'title' => $title,
                        'url'   => $url ?: '#'
                    ];
                }
            }
        }
        return $result;
    };

    // Loans menu
    $meta['loans_sidebar']   = $formatMenu($request->loans_sidebar ?? []);
    $meta['loans_overview']  = $formatMenu($request->loans_overview ?? []);
    $meta['loans_amount']    = $formatMenu($request->loans_amount ?? []);
    $meta['loans_type']      = $formatMenu($request->loans_type ?? []);

    // Credit card menu
    $meta['credit_overview'] = $formatMenu($request->credit_overview ?? []);
    $meta['credit_category'] = $formatMenu($request->credit_category ?? []);
    $meta['credit_extra']    = $formatMenu($request->credit_extra ?? []);

    // Logo
    if ($request->hasFile('logo')) {
        $path = public_path('uploads/logo');
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $file = $request->file('logo');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move($path, $filename);

        $meta['logo'] = $filename;
    }

    // Hero Image
    if ($request->hasFile('hero_image')) {
        $path = public_path('uploads/hero');
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $file = $request->file('hero_image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move($path, $filename);

        $meta['hero_image'] = $filename;
    }

    $setting->meta = json_encode($meta);
    $setting->save();

    return back()->with('success', 'Site information updated successfully!');
}






    public function footerPage()
    {
        $settings = Setting::where('name','footer_settings')->first();
        return view('dashboard.footer', compact('settings'));
    }

    public function updateFooter(Request $request)
    {

        // echo '<pre>'; print_r($request->all()); exit;            
        $setting = Setting::firstOrCreate(
            ['name' => 'footer_settings'],
            ['meta' => json_encode([])]
        );

        $meta = json_decode($setting->meta, true) ?? [];

        $meta['email'] = $request->email;
        $meta['phone'] = $request->phone;
        $meta['copyright'] = $request->copyright;

        $meta['company_links'] = $request->company_links ?? [];
        $meta['legal_links'] = $request->legal_links ?? [];
        $meta['services'] = $request->services ?? [];

        $setting->meta = json_encode($meta);
        $setting->save();

        return back()->with('success', 'Footer updated!');
    }







public function heroPage()
{
    $settings = Setting::where('name','hero_section')->first();
return view('dashboard.hero-settings', compact('settings'));


}

public function updateHero(Request $request)
{
    $request->validate([
        'top_text' => 'nullable|string|max:255',
        'heading' => 'nullable|string',
        'description' => 'nullable|string',
        'left_image' => 'nullable|image|mimes:jpg,jpeg,png',
        'right_image' => 'nullable|image|mimes:jpg,jpeg,png',
    ]);

    $setting = Setting::firstOrCreate(
        ['name' => 'hero_section'],
        ['meta' => json_encode([])]
    );

    $meta = json_decode($setting->meta, true) ?? [];

    $meta['top_text'] = $request->top_text;
    $meta['heading'] = $request->heading;
    $meta['description'] = $request->description;

    if ($request->hasFile('left_image')) {

        if (!empty($meta['left_image']) && file_exists(public_path('uploads/hero/'.$meta['left_image']))) {
            unlink(public_path('uploads/hero/'.$meta['left_image']));
        }

        $file = $request->file('left_image');
        $filename = 'left_'.time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/hero'), $filename);

        $meta['left_image'] = $filename;
    }
    if ($request->hasFile('right_image')) {

        if (!empty($meta['right_image']) && file_exists(public_path('uploads/hero/'.$meta['right_image']))) {
            unlink(public_path('uploads/hero/'.$meta['right_image']));
        }

        $file = $request->file('right_image');
        $filename = 'right_'.time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/hero'), $filename);

        $meta['right_image'] = $filename;
    }

    $setting->meta = json_encode($meta);
    $setting->save();

    return back();
}





// emi page

public function emiPage()
{
    $settings = Setting::where('name','emi_section')->first();
    return view('dashboard.emi-settings', compact('settings'));
}

public function updateEmi(Request $request)
{
//  echo '<pre>'; print_r($request->all()); exit;  

$setting = Setting::firstOrCreate(
        ['name' => 'emi_section'],
        ['meta' => json_encode([])]
    );

    $meta = json_decode($setting->meta, true) ?? [];

    $meta['title'] = $request->title;
    $meta['note'] = $request->note;

    $meta['buttons'] = $request->buttons;
    if ($request->hasFile('image')) {

        if (!empty($meta['image']) && file_exists(public_path('uploads/emi/'.$meta['image']))) {
            unlink(public_path('uploads/emi/'.$meta['image']));
        }

        $file = $request->file('image');
        $filename = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/emi'), $filename);

        $meta['image'] = $filename;
    }

    $setting->meta = json_encode($meta);
    $setting->save();

    return back();
}



//why-page

public function whyPage()

{
    $settings = Setting::where('name','why_section')->first();
    return view('dashboard.why-settings', compact('settings'));
}  
public function updateWhy(Request $request)
{
    // dd($request->all());
    $setting = Setting::firstOrCreate(
        ['name' => 'why_section'],
        ['meta' => json_encode([])]
    );

    $meta = json_decode($setting->meta, true) ?? [];

    $meta['title'] = $request->title;
    $meta['subtitle'] = $request->subtitle;

    $meta['features'] = $request->features;

    $setting->meta = json_encode($meta);
    $setting->save();
    $features = [];

$features = [];


if ($request->has('features')) {
    foreach ($request->features as $feature) {

        if (empty($feature['title']) && empty($feature['desc'])) {
            continue;
        }

        $features[] = [
            'title' => $feature['title'] ?? '',
            'icon'  => $feature['icon'] ?? '',
            'desc'  => $feature['desc'] ?? '',
        ];
    }
}


$meta['features'] = $features;
    return back()->with('success', 'Why Section Updated!');
}





public function aboutPage()
{
    $settings = Setting::where('name', 'about_section')->first();
    // Decode meta for the form
    $about = json_decode($settings->meta ?? '{}', true);
    return view('dashboard.about-settings', compact('settings', 'about'));
}

public function updateAbout(Request $request)
{   
    $request->validate([
        'title' => 'required|string|max:255',
        'subtitle' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif',
    ]);

    // Get or create the setting
    $setting = Setting::firstOrCreate(
        ['name' => 'about_section'],
        ['meta' => json_encode([])]
    );

    // Decode existing meta
    $meta = json_decode($setting->meta, true) ?? [];

    // Handle image upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $fileName = 'about_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/about'), $fileName);
        $meta['image'] = $fileName;
    }

    // Save other fields
    $meta['title'] = $request->title ?? $meta['title'] ?? '';
    $meta['subtitle'] = $request->subtitle ?? $meta['subtitle'] ?? '';
    $meta['description'] = $request->description ?? $meta['description'] ?? '';

    // Save to database
    $setting->meta = json_encode($meta);
    $setting->save();

    return redirect()->back()->with('success', 'About section updated successfully!');
}









public function processPage()
{
    $settings = Setting::where('name', 'process_section')->first();
    return view('dashboard.process-settings', compact('settings'));
}

public function updateProcess(Request $request)
{
//  echo '<pre>'; print_r($request->all()); exit; 
    $request->validate([
        'title' => 'required|string',
        'subtitle' => 'nullable|string',
        'steps' => 'required|array',
        'steps.*.title' => 'required|string',
        'steps.*.description' => 'required|string',
        'steps.*.icon' => 'nullable|string'
    ]);

    $setting = Setting::where('name', 'process_section')->first();

    if (!$setting) {
        $setting = new Setting();
        $setting->name = 'process_section';
    }

    $meta = !empty($setting->meta) ? json_decode($setting->meta, true) : [];

    $meta['title'] = $request->title;
    $meta['subtitle'] = $request->subtitle;
    $meta['steps'] = $request->steps;

    $setting->meta = json_encode($meta);
    $setting->save();

    return back()->with('success', 'Process section updated!');
}


public function financePage()
{
    $finance = Setting::where('name', 'finance_section')->first();
    return view('dashboard.finance', compact('finance'));
}

 public function updateFinance(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stats' => 'nullable|array',
        ]);
        $setting = Setting::firstOrCreate(
            ['name' => 'finance_section'],
            ['meta' => json_encode([])]
        );

        $meta = json_decode($setting->meta, true) ?? [];
        $meta['heading'] = $request->heading;
        $meta['description'] = $request->description;
        $meta['stats'] = $request->stats ?? [];
        $setting->meta = json_encode($meta, JSON_UNESCAPED_UNICODE);
        $setting->save();

        return back()->with('success', 'Finance section updated!');
    }



public function teamPage() {
    $settings = Setting::where('name', 'team_section')->first();

    $team = json_decode($settings->meta ?? '{}', true);
    $members = $team['members'] ?? [];
    return view('dashboard.team-settings', compact('members','settings'));
    }

    public function updateteam(Request $request) {
        // dd($request->all());
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'members.*.name' => 'required|string|max:255',
            'members.*.role' => 'nullable|string|max:255',
            'members.*.image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'members.*.bg_color' => 'nullable|string|max:7'
        ]);

        $setting = Setting::firstOrCreate(['name' => 'team_section']);
         $members = $request->members ?? [];

foreach ($members as $i => $member) {
    if (!empty($member['image']) && $member['image'] instanceof \Illuminate\Http\UploadedFile) {

        $file = $member['image'];
        $filename = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('uploads/team'), $filename);

        $members[$i]['image'] = $filename; // store only filename
    }
    elseif (!empty($member['existing_image'])) {

        $members[$i]['image'] = $member['existing_image'];
    }

    else {
        $members[$i]['image'] = null;
    }
}
        $setting->meta = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'members' => $members
        ];

        $setting->save();

        return redirect()->back()->with('success', 'Team section updated!');
    }
}
