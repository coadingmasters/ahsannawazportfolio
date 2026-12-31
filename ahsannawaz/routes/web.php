<?php

use App\Http\Controllers\Admin\AlertController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MeetingController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\WhatsAppAlertController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MailCheckController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProjectPageController;
use App\Http\Controllers\VisitController;
use App\Models\Post;
use App\Models\Project;
use App\Models\SkillGroup;
use App\Models\SkillItem;
use App\Support\Social;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/about', 'about')->name('about');

Route::view('/services', 'services')->name('services');
Route::get('/services/{key}', [DetailController::class, 'service'])->name('service');

Route::view('/packages', 'packages')->name('packages');
Route::get('/packages/{key}', [DetailController::class, 'package'])->name('package');

Route::view('/skills', 'skills')->name('skills');

// The page for clients in the United States, the first country this site is made for.
Route::view('/laravel-developer-usa', 'usa')->name('usa');

// The cost tool: parts, a price at once, and the plan goes along into a call or a message.
Route::view('/software-cost-calculator', 'cost')->name('cost');

// HubSpot or an own CRM: what both cost over the years. Prices: config/hubspot.php.
Route::view('/hubspot-vs-custom-crm', 'hubspot')->name('hubspot');

// A small CRM with invented data to try in the browser: config/demo.php, js/demo.js.
Route::view('/crm-demo', 'demo')->name('demo');

// The free email check: SPF, DKIM and DMARC of any domain. config/mailcheck.php, app/Support/Mail, js/mail-check.js.
Route::get('/email-domain-check', [MailCheckController::class, 'show'])->name('mailcheck');
Route::post('/email-domain-check', [MailCheckController::class, 'check'])->middleware('throttle:15,1')->name('mailcheck.run');

// The projects are asked for when the page opens, not when the routes are cached.
Route::get('/process', [ProjectPageController::class, 'process'])->name('process');

Route::get('/projects', [ProjectPageController::class, 'index'])->name('projects');
Route::get('/projects/{slug}', [ProjectPageController::class, 'show'])->name('project');

Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('post');

// Computers see this page before WhatsApp opens. Phones go straight to WhatsApp.
Route::get('/whatsapp', fn () => Social::all()['whatsapp'] ? view('whatsapp') : redirect()->route('contact'))->name('chat');

// The emails of the blog: joining, and the personal link to leave again.
Route::post('/newsletter', [NewsletterController::class, 'join'])->name('newsletter.join');
Route::get('/newsletter/open/{send}.gif', [NewsletterController::class, 'open'])->name('newsletter.open');
Route::get('/newsletter/go/{send}', [NewsletterController::class, 'click'])->name('newsletter.click');
Route::get('/newsletter/leave/{subscriber:token}', [NewsletterController::class, 'ask'])->name('newsletter.leave');
Route::post('/newsletter/leave/{subscriber:token}', [NewsletterController::class, 'leave'])->name('newsletter.left');

Route::view('/faq', 'faq')->name('faq');
Route::view('/privacy-policy', 'privacy')->name('privacy');
Route::view('/terms-of-service', 'terms')->name('terms');

// The readable index. Search engines get /sitemap.xml instead.
Route::get('/sitemap', function () {
    return view('sitemap-page', [
        'posts' => Post::published()->latestFirst()->get(),
    ]);
})->name('sitemap.page');

// The visitor counter of the dashboard (js/visit.js).
Route::post('/hit', [VisitController::class, 'store'])->middleware('throttle:60,1')->name('hit');

Route::get('/cv', [CvController::class, 'download'])->name('cv.download');

/*
|--------------------------------------------------------------------------
| SEO
|--------------------------------------------------------------------------
*/

// Generated rather than a static file, so it never drifts from the routes.
Route::get('/sitemap.xml', function () {
    // Per-page lastmod. Every URL used to carry the same date, which tells a
    // crawler nothing about what actually changed and wastes its budget
    // re-fetching pages that did not.
    $skillsChanged = max(SkillItem::max('updated_at'), SkillGroup::max('updated_at'));
    $projectsChanged = Project::max('updated_at');
    $postsChanged = Post::published()->max('updated_at');
    $anyContent = collect([$skillsChanged, $projectsChanged, $postsChanged])->filter()->max();

    // A date only where the real one is known: Google stops trusting dates that move without a change.
    $stamp = fn ($value) => $value ? Carbon::parse($value)->toAtomString() : null;
    $written = fn (string $page) => $stamp(config("legal.{$page}.updated"));

    $pages = [
        ['loc' => url('/'), 'priority' => '1.0', 'freq' => 'weekly', 'lastmod' => $stamp($anyContent)],
        ['loc' => route('services'), 'priority' => '0.9', 'freq' => 'monthly'],
        ['loc' => route('packages'), 'priority' => '0.9', 'freq' => 'monthly'],
        ['loc' => route('usa'), 'priority' => '1.0', 'freq' => 'weekly', 'lastmod' => $stamp('2026-12-29')],
        ['loc' => route('cost'), 'priority' => '0.9', 'freq' => 'monthly', 'lastmod' => $stamp('2026-12-29')],
        ['loc' => route('hubspot'), 'priority' => '0.9', 'freq' => 'monthly', 'lastmod' => $stamp(config('hubspot.checked'))],
        ...(config('mailcheck.live') ? [['loc' => route('mailcheck'), 'priority' => '0.9', 'freq' => 'monthly', 'lastmod' => $stamp(config('mailcheck.checked'))]] : []),
        ['loc' => route('demo'), 'priority' => '0.9', 'freq' => 'monthly', 'lastmod' => $stamp('2026-12-29')],
        ['loc' => route('projects'), 'priority' => '0.9', 'freq' => 'weekly', 'lastmod' => $stamp($projectsChanged)],
        ['loc' => route('skills'), 'priority' => '0.8', 'freq' => 'monthly', 'lastmod' => $stamp($skillsChanged)],
        ['loc' => route('process'), 'priority' => '0.8', 'freq' => 'monthly'],
        ['loc' => route('about'), 'priority' => '0.8', 'freq' => 'monthly', 'lastmod' => $stamp('2026-12-30')],
        ['loc' => route('book'), 'priority' => '0.9', 'freq' => 'weekly'],
        ['loc' => route('contact'), 'priority' => '0.7', 'freq' => 'yearly'],
        ['loc' => route('faq'), 'priority' => '0.7', 'freq' => 'monthly'],
        ['loc' => route('sitemap.page'), 'priority' => '0.4', 'freq' => 'monthly', 'lastmod' => $stamp($anyContent)],
        ['loc' => route('privacy'), 'priority' => '0.3', 'freq' => 'yearly', 'lastmod' => $written('privacy')],
        ['loc' => route('terms'), 'priority' => '0.3', 'freq' => 'yearly', 'lastmod' => $written('terms')],
    ];

    foreach (config('details.packages') as $key => $detail) {
        $pages[] = ['loc' => route('package', $key), 'priority' => '0.9', 'freq' => 'monthly'];
    }
    foreach (config('details.services') as $key => $detail) {
        $pages[] = ['loc' => route('service', $key), 'priority' => '0.9', 'freq' => 'monthly'];
    }

    foreach (Project::showcase() as $project) {
        $pages[] = ['loc' => route('project', $project->slug), 'priority' => '0.8', 'freq' => 'monthly', 'lastmod' => $stamp($project->updated_at),
            'images' => collect([$project->has_real_image ? $project->image_url : null])->concat($project->shots->pluck(0))->filter()->unique()->values()->all()];
    }

    if (Post::published()->exists()) {
        $pages[] = ['loc' => route('blog'), 'priority' => '0.7', 'freq' => 'weekly', 'lastmod' => $stamp($postsChanged)];

        foreach (Post::published()->latestFirst()->get() as $post) {
            $pages[] = [
                'loc' => route('post', $post),
                'priority' => '0.6',
                'freq' => 'monthly',
                'lastmod' => $stamp($post->updated_at),
                'images' => $post->pictures,
            ];
        }
    }

    return response()
        ->view('sitemap', compact('pages'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

// The free calls. The token in the address is the key to one booked call.
Route::get('/book-a-call', [BookingController::class, 'show'])->name('book');
Route::get('/book-a-call/times', [BookingController::class, 'times'])->middleware('throttle:40,1')->name('book.times');
Route::post('/book-a-call', [BookingController::class, 'store'])->middleware('throttle:20,1')->name('book.store');
Route::prefix('book-a-call/{meeting:token}')->controller(BookingController::class)->middleware('throttle:40,1')->group(function () {
    Route::get('/', 'ticket')->name('call');
    Route::get('/calendar.ics', 'calendar')->name('call.ics');
    Route::get('/change', 'change')->name('call.change');
    Route::post('/change', 'move')->name('call.move');
    Route::post('/cancel', 'cancel')->name('call.cancel');
});

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Admin Auth
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Guest-only routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware('auth')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/search', [DashboardController::class, 'search'])->name('search');

        // Messages from the contact form
        // The booked calls and the hours for them
        Route::get('meetings', [MeetingController::class, 'index'])->name('meetings.index');
        Route::post('meetings/hours', [MeetingController::class, 'settings'])->name('meetings.hours');
        Route::post('meetings/{meeting}/note', [MeetingController::class, 'note'])->name('meetings.note');
        Route::post('meetings/{meeting}/move', [MeetingController::class, 'move'])->name('meetings.move');
        Route::post('meetings/{meeting}/cancel', [MeetingController::class, 'cancel'])->name('meetings.cancel');
        Route::delete('meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');

        Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
        Route::post('messages/{message}/unread', [MessageController::class, 'unread'])->name('messages.unread');

        // Uploaded pictures
        Route::get('media', [MediaController::class, 'index'])->name('media');

        // Site settings (CV upload)
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings/social', [SettingController::class, 'social'])->name('settings.social');
        Route::post('settings/prices', [SettingController::class, 'prices'])->name('settings.prices');
        Route::post('settings/cost', [SettingController::class, 'cost'])->name('settings.cost');
        Route::post('settings/mail', [SettingController::class, 'mail'])->name('settings.mail');
        Route::delete('settings/mail', [SettingController::class, 'forgetMail'])->name('settings.mail.forget');
        Route::post('settings/cv', [SettingController::class, 'uploadCv'])->name('settings.cv.upload');
        Route::delete('settings/cv', [SettingController::class, 'deleteCv'])->name('settings.cv.delete');

        // Alerts on the phone of the owner
        Route::post('alerts', [AlertController::class, 'store'])->middleware('throttle:12,1')->name('alerts.store');
        Route::post('alerts/test', [AlertController::class, 'test'])->middleware('throttle:6,1')->name('alerts.test');
        Route::post('alerts/names', [AlertController::class, 'names'])->name('alerts.names');
        Route::post('alerts/whatsapp', [WhatsAppAlertController::class, 'save'])->middleware('throttle:10,1')->name('alerts.whatsapp');
        Route::post('alerts/whatsapp/test', [WhatsAppAlertController::class, 'test'])->middleware('throttle:4,1')->name('alerts.whatsapp.test');
        Route::delete('alerts/whatsapp', [WhatsAppAlertController::class, 'destroy'])->name('alerts.whatsapp.destroy');
        Route::delete('alerts/{device}', [AlertController::class, 'destroy'])->name('alerts.destroy');

        // Skills: cards, their skills and the logo strip
        Route::post('skills/order/{what}', [SkillController::class, 'order'])->whereIn('what', ['groups', 'items', 'strip'])->name('skills.order');
        Route::get('skills/groups/create', [SkillController::class, 'createGroup'])->name('skills.groups.create');
        Route::post('skills/groups', [SkillController::class, 'storeGroup'])->name('skills.groups.store');
        Route::get('skills/groups/{group}/edit', [SkillController::class, 'editGroup'])->name('skills.groups.edit');
        Route::put('skills/groups/{group}', [SkillController::class, 'updateGroup'])->name('skills.groups.update');
        Route::delete('skills/groups/{group}', [SkillController::class, 'destroyGroup'])->name('skills.groups.destroy');
        Route::post('skills/groups/{group}/toggle', [SkillController::class, 'toggleGroup'])->name('skills.groups.toggle');
        Route::resource('skills', SkillController::class)->except('show');

        // Projects CRUD (no show() on the controller — index is the detail view)
        // bulk-destroy must sit before the resource so it isn't caught by projects/{project}
        Route::post('projects/order', [ProjectController::class, 'order'])->name('projects.order');
        Route::post('projects/{project}/featured', [ProjectController::class, 'toggleFeatured'])->name('projects.featured');
        Route::post('projects/{project}/copy', [ProjectController::class, 'copy'])->name('projects.copy');
        Route::post('projects/starters', [ProjectController::class, 'starters'])->name('projects.starters');
        Route::post('projects/bulk-destroy', [ProjectController::class, 'bulkDestroy'])->name('projects.bulk-destroy');
        Route::resource('projects', ProjectController::class)->except('show');
        Route::post('projects/{project}/toggle', [ProjectController::class, 'toggleActive'])->name('projects.toggle');

        // Blog posts
        Route::post('posts/picture', [PostController::class, 'picture'])->name('posts.picture');
        Route::resource('posts', PostController::class)->except('show');
        Route::post('posts/{post}/toggle', [PostController::class, 'toggleActive'])->name('posts.toggle');

        // Newsletter
        Route::get('subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('subscribers/list.csv', [SubscriberController::class, 'export'])->name('subscribers.export');
        Route::post('subscribers/work', [SubscriberController::class, 'work'])->name('subscribers.work');
        Route::post('subscribers/automations/{kind}', [SubscriberController::class, 'automation'])->whereIn('kind', array_keys(config('newsletter.automations')))->name('subscribers.automation');
        Route::post('campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
        Route::put('campaigns/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
        Route::delete('campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
        Route::get('campaigns/{campaign}/preview', [CampaignController::class, 'preview'])->name('campaigns.preview');
        Route::post('campaigns/{campaign}/copy', [CampaignController::class, 'copy'])->name('campaigns.copy');
        Route::post('campaigns/{campaign}/stop', [CampaignController::class, 'stop'])->name('campaigns.stop');
        Route::delete('subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');

        // Testimonials
        Route::post('testimonials/order', [TestimonialController::class, 'order'])->name('testimonials.order');
        Route::resource('testimonials', TestimonialController::class)->except('show');
        Route::post('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggleActive'])->name('testimonials.toggle');
    });
});
