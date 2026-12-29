<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Newsletter;
use App\Support\Cost;
use App\Support\Packages;
use App\Support\Social;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public const CV_PATH = 'cv_path';
    public const CV_NAME = 'cv_original_name';
    public const CV_SIZE = 'cv_size';
    public const CV_UPLOADED_AT = 'cv_uploaded_at';

    public function index()
    {
        return view('admin.settings.index', [
            'cvPath'       => Setting::get(self::CV_PATH),
            'cvName'       => Setting::get(self::CV_NAME),
            'cvSize'       => Setting::get(self::CV_SIZE),
            'cvUploadedAt' => Setting::get(self::CV_UPLOADED_AT),
        ]);
    }

    /** The WhatsApp button and the profile links. */
    public function social(Request $request)
    {
        $request->merge(['whatsapp' => Social::number($request->input('whatsapp'))]);
        $data = $request->validate([
            'whatsapp' => ['nullable', 'regex:/^[1-9]\d{8,14}$/'],
            'whatsapp_label' => 'required|string|max:40',
            'whatsapp_message' => 'required|string|max:300',
        ] + array_fill_keys(array_keys(Social::LINKS), 'nullable|url:https,http|max:300'), [
            'whatsapp.regex' => 'Please write the whole number, for example 0314 0525292 or +92 314 0525292.',
        ]);

        Setting::put(Social::KEY, json_encode(['whatsapp_on' => $request->boolean('whatsapp_on')] + array_map(fn ($value) => (string) $value, $data)));

        return redirect()->route('admin.settings.index')->with('success', 'Saved. Your website shows it now.');
    }

    /** The starting prices on the Packages page. An empty field means the price comes with the quote. */
    public function prices(Request $request)
    {
        $data = $request->validateWithBag('prices', [
            'price' => ['required', 'array:'.implode(',', array_keys(Packages::offers()))],
            'price.*' => 'nullable|integer|min:1|max:1000000',
        ], ['price.*' => 'Only a whole number, for example 1200.']);

        Setting::put(Packages::KEY, json_encode(array_filter($data['price'])));

        return redirect()->to(route('admin.settings.index').'#prices')->with('success', 'Saved. The Packages page shows it now.');
    }

    /** The parts of the cost tool. An empty field goes back to the first price in config/cost.php. */
    public function cost(Request $request)
    {
        $data = $request->validateWithBag('cost', [
            'part' => ['required', 'array:'.implode(',', array_keys(config('cost.parts')))],
            'part.*' => 'nullable|integer|min:1|max:1000000',
        ], ['part.*' => 'Only a whole number, for example 400.']);

        Setting::put(Cost::KEY, json_encode(array_filter($data['part'])));

        return redirect()->to(route('admin.settings.index').'#cost')->with('success', 'Saved. The cost tool uses these prices now.');
    }

    /** The mailbox the newsletter is sent from. The password is locked with the key of this site and never shown again. */
    public function mail(Request $request)
    {
        $old = Newsletter::box();
        $data = $request->validateWithBag('mail', [
            'mail_address' => 'required|email|max:150',
            'mail_name' => 'required|string|max:80',
            'mail_host' => ['required', 'max:150', 'regex:/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?$/i'],
            'mail_port' => 'required|integer|in:465,587,2525',
            'mail_password' => [$old ? 'nullable' : 'required', 'string', 'max:300'],
        ], ['mail_host.regex' => 'Only the name of the server, for example smtp.hostinger.com.'],
            ['mail_address' => 'address', 'mail_name' => 'name', 'mail_host' => 'server', 'mail_port' => 'port', 'mail_password' => 'password']);

        // The saved password belongs to the saved server and address only.
        $same = $old && $old['host'] === $data['mail_host'] && $old['address'] === $data['mail_address'];
        if (blank($data['mail_password'] ?? null) && ! $same) {
            return back()->withInput($request->except('mail_password'))->withErrors(['mail_password' => 'Please write the password of this mailbox.'], 'mail')->withFragment('mail');
        }

        $box = [
            'address' => $data['mail_address'], 'name' => $data['mail_name'], 'host' => $data['mail_host'], 'port' => (int) $data['mail_port'],
            'password' => filled($data['mail_password'] ?? null) ? Crypt::encryptString($data['mail_password']) : $old['password'],
        ];

        if ($why = Newsletter::check($box)) {
            return back()->withInput($request->except('mail_password'))->withErrors(['mail_host' => $why], 'mail')->withFragment('mail');
        }

        Setting::put(Newsletter::MAIL, json_encode($box));

        return redirect()->to(route('admin.settings.index').'#mail')->with('success', 'The mailbox works. You can send emails now.');
    }

    public function forgetMail()
    {
        Setting::forget(Newsletter::MAIL);

        return redirect()->to(route('admin.settings.index').'#mail')->with('success', 'The mailbox is removed.');
    }

    public function uploadCv(Request $request)
    {
        $request->validate([
            'cv' => 'required|file|mimes:pdf|max:5120',
        ], [
            'cv.required' => 'Choose a PDF file to upload.',
            'cv.mimes'    => 'The CV must be a PDF file.',
            'cv.max'      => 'The CV may not be larger than 5 MB.',
        ]);

        // Replace any previous file so old CVs don't pile up on disk.
        $old = Setting::get(self::CV_PATH);
        if ($old) {
            Storage::disk('public')->delete($old);
        }

        $file = $request->file('cv');
        $path = $file->store('cv', 'public');

        Setting::put(self::CV_PATH, $path);
        Setting::put(self::CV_NAME, $file->getClientOriginalName());
        Setting::put(self::CV_SIZE, (string) $file->getSize());
        Setting::put(self::CV_UPLOADED_AT, now()->toDateTimeString());

        return redirect()->route('admin.settings.index')
            ->with('success', 'CV uploaded successfully! The Download CV buttons are now live.');
    }

    public function deleteCv()
    {
        $path = Setting::get(self::CV_PATH);

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        foreach ([self::CV_PATH, self::CV_NAME, self::CV_SIZE, self::CV_UPLOADED_AT] as $key) {
            Setting::forget($key);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'CV removed. The Download CV buttons now give the standard CV of the site.');
    }
}
