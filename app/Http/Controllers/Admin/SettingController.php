<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        abort_unless(request()->user()->can(Permissions::SETTINGS_MANAGE), 403);

        return view('settings.index', [
            'settings' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function general(): View
    {
        return $this->index();
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can(Permissions::SETTINGS_MANAGE), 403);

        $data = $request->validate([
            'hospital_name' => ['nullable', 'string', 'max:150'],
            'referral_number_format' => ['nullable', 'string', 'max:40'],
            'transfer_number_format' => ['nullable', 'string', 'max:40'],
            'max_upload_kb' => ['nullable', 'integer', 'min:512', 'max:51200'],
            'session_timeout' => ['nullable', 'integer', 'min:15', 'max:480'],
        ]);

        foreach ($data as $key => $value) {
            Setting::setValue('general', $key, (string) $value);
        }

        return back()->with('success', 'Settings saved.');
    }
}
