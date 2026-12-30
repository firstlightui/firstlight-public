<?php

/*
 * NativePHP Mobile plugins Firstlight publishes alongside firstlightui/nativephp.
 *
 * Available plugins show install commands. Label public betas explicitly and pin their
 * install command so Composer doesn't select an older stable release. Omit stable versions.
 */

return [
    'plugins' => [
        [
            'slug' => 'app-guard',
            'name' => 'App Guard',
            'package' => 'firstlightui/app-guard',
            'status' => 'available',
            'summary' => 'An app lock for NativePHP Mobile: hide the app in the app switcher, cover it when it returns after a timeout, keep protected screens closed, and copy secrets to a clipboard that clears itself.',
            'description' => 'App Guard gives NativePHP Mobile apps the pieces of an app lock that the platform doesn’t provide. It holds the lock state, guards routes and covers the app natively. Your app draws the lock screen, so it looks like the rest of the app. Pair it with NativePHP’s biometrics plugin for Face ID, Touch ID or fingerprint unlock.',
            'features' => [
                ['Privacy cover', 'Blurs the app in the iOS app switcher. On Android it sets FLAG_SECURE, which also blocks screenshots and screen recording.'],
                ['Return shield', 'After a timeout you choose, an opaque view covers the app before its first frame on return, so nothing shows until your lock screen is ready. It shows your own image, your splash screen or your app icon.'],
                ['App lock', 'An app-lock route middleware and a RequiresUnlock trait keep protected screens closed while the app is locked, including deep links. The unlocked state lives in memory, so every cold start begins locked.'],
                ['Optional PIN', 'Stores only a password hash in secure storage, with a wrong-attempt budget that survives restarts.'],
                ['Sensitive copy', 'Puts text on the clipboard for this device only and removes it after up to an hour.'],
                ['Lifecycle events', 'Backgrounded and Foregrounded, with time away measured natively on a clock that keeps running while the device sleeps.'],
            ],
            'platforms' => [
                ['App switcher', 'A blur over the app while it is inactive', 'FLAG_SECURE: the app shows blank and can’t be captured'],
                ['Return after the timeout', 'The shield over every window before the first frame', 'The shield over the window before the first frame'],
                ['Unlock prompt, with nativephp/mobile-biometrics', 'Face ID or Touch ID, falling back to the device passcode', 'Fingerprint or face unlock, with no passcode fallback'],
            ],
            'requirements' => 'Requires PHP 8.4 or later, NativePHP Mobile ^4.7, iOS 18 or later, Android 10 (API 29) or later. The PIN needs nativephp/mobile-secure-storage at runtime.',
            'install' => [
                'composer require firstlightui/app-guard',
                'php artisan native:plugin:register firstlightui/app-guard',
            ],
            'usage' => [
                'file' => 'routes/native.php and VaultScreen.php',
                'code' => <<<'PHP'
Route::middleware('app-lock')->group(function () {
    Route::native('/vault', VaultScreen::class)->name('vault');
    Route::native('/lock', LockScreen::class)->name('lock');
});

// A screen with protected content
class VaultScreen extends NativeComponent
{
    use RequiresUnlock;
}
PHP,
            ],
            'docs' => [
                'label' => 'Build an app lock screen',
                'path' => 'how-to/build-an-app-lock-screen',
            ],
            'github' => 'https://github.com/firstlightui/app-guard',
            'packagist' => 'https://packagist.org/packages/firstlightui/app-guard',
        ],
        [
            'slug' => 'local-ocr',
            'name' => 'Local OCR',
            'package' => 'firstlightui/local-ocr',
            'status' => 'available',
            'summary' => 'Scan multi-page documents with the system scanner and read their text on the phone: VisionKit and Apple Vision on iOS, ML Kit on Android.',
            'description' => 'Local OCR opens the platform’s own document scanner, then recognises the text without sending an image or a word off the device. It returns structured text for each page, ready for your app to interpret, or for an on-device model to work with.',
            'features' => [
                ['System document scanner', 'The user scans as many pages as they need in the platform’s own scanner. Pages are kept as JPEGs in the app’s private temporary storage until you discard them.'],
                ['On-device text recognition', 'Blocks, lines and words for each page, with confidence scores and bounding boxes.'],
                ['Capability check', 'Reports whether capture and recognition are available on the device before you offer them.'],
                ['Asynchronous, Laravel-style', 'Capture and recognition return straight away and report back through events, with fluent callbacks or #[On] listeners on your screen.'],
                ['PHP and JavaScript', 'A PHP facade, plus a JavaScript package for apps with a web front end.'],
            ],
            'platforms' => [
                ['Scanner', 'VisionKit document camera', 'ML Kit Document Scanner, in Google Play services'],
                ['Text recognition', 'Apple Vision, with a choice of languages and a fast mode', 'ML Kit Text Recognition, Latin script, bundled model'],
                ['Requires', 'iOS 18 or later; capture needs a real device', 'Android 8 (API 26) or later with Google Play services'],
            ],
            'requirements' => 'Requires PHP 8.4 or later, NativePHP Mobile ^4.6.1, iOS 18 or later, Android 8 (API 26) or later with Google Play services. Capture needs a real device; recognition also runs in the iOS Simulator.',
            'install' => [
                'composer require firstlightui/local-ocr',
                'php artisan native:plugin:register firstlightui/local-ocr',
            ],
            'usage' => [
                'file' => 'ScanScreen.php',
                'code' => <<<'PHP'
LocalOcr::capture()
    ->pagesCaptured(function (PagesCaptured $event) {
        LocalOcr::recognize($event->pages)
            ->textRecognized(function (TextRecognized $result) use ($event) {
                $this->text = $result->result['text'];
                LocalOcr::discard($event->pages);
            });
    })
    ->captureCancelled(fn () => $this->status = 'Cancelled');
PHP,
            ],
            'docs' => [
                'label' => 'Scan documents and read their text',
                'path' => 'how-to/scan-documents',
            ],
            'github' => 'https://github.com/firstlightui/local-ocr',
            'packagist' => 'https://packagist.org/packages/firstlightui/local-ocr',
        ],
        [
            'slug' => 'chunked-recorder',
            'name' => 'Chunked Recorder',
            'package' => 'firstlightui/chunked-recorder',
            'status' => 'available',
            'summary' => 'Upload playable audio while someone records. Show elapsed time, microphone level and upload progress, even as they move between screens.',
            'description' => 'Chunked Recorder splits audio into five-second AAC files by default. Your server can play each file as it arrives. If the connection drops, the phone keeps the unsent files and retries in order.',
            'features' => [
                ['Capture', 'Choose a chunk length from one to sixty seconds. Pause or stop to save the last partial chunk.'],
                ['Interruptions', 'Show why recording paused after a call or microphone change. Only resume when the user chooses to.'],
                ['Uploads', 'Supply a direct HTTPS URL with no redirects and a short-lived grant for this recording. Each retry uses the same PUT address and audio.'],
                ['Progress', 'Read the number of chunks saved and acknowledged for each recording, including after you reopen the app.'],
            ],
            'platforms' => [
                ['Screen lock', 'Background audio session', 'Microphone foreground service with an ongoing notification'],
                ['Queued audio', 'iOS file protection, readable after first unlock', 'Encrypted with a Keystore-backed key'],
                ['Transfers', 'Background URLSession', 'WorkManager'],
            ],
            'requirements' => 'Requires PHP 8.3+, NativePHP Mobile ^4.10.2 and iOS 18.2+ or Android API 29+. Mobile defaults to API 33. For Android 10 to 12L, set NATIVEPHP_ANDROID_MIN_SDK=29 if all plugins support it. Rebuild after registration.',
            'install' => [
                'composer require firstlightui/chunked-recorder',
                'php artisan native:plugin:register firstlightui/chunked-recorder',
            ],
            'usage' => [
                'file' => 'VoiceNote.php',
                'code' => <<<'PHP'
use FirstlightUI\ChunkedRecorder\Facades\ChunkedRecorder as Recorder;

// When returning to a recording, read its saved progress.
$progress = Recorder::status($id);
$elapsed = intdiv($progress->elapsedMs, 1000);
$unacknowledged = $progress->total - $progress->uploaded;
PHP,
            ],
            'docs' => [
                'label' => 'Record and upload audio',
                'path' => 'how-to/record-and-upload-audio',
            ],
            'github' => 'https://github.com/firstlightui/chunked-recorder',
            'packagist' => 'https://packagist.org/packages/firstlightui/chunked-recorder',
        ],
        [
            'slug' => 'local-speech',
            'name' => 'Local Speech',
            'package' => 'firstlightui/local-speech',
            'status' => 'available',
            'status_label' => 'Beta',
            'summary' => 'Turn speech into text on iOS and Android. Preview the words as someone speaks, without uploading audio.',
            'description' => 'Local Speech transcribes audio from the microphone using the phone’s installed language models. Your app receives the text through PHP events. If local recognition is unavailable, you can offer typing instead.',
            'features' => [
                ['Follow the phone’s language', 'Use the device preferences or request a specific locale such as en-AU. Speech never switches to a cloud recogniser.'],
                ['Preview as people speak', 'Replace the preview with each partial result. Some phones only return the final text.'],
                ['Keep the final transcript', 'Stop listening with a second tap or let the recogniser finish. Each result carries a session ID so you can ignore late previews.'],
            ],
            'platforms' => [
                ['Recognition', 'SpeechAnalyzer on iOS 26+, SFSpeechRecognizer on earlier versions', 'On-device SpeechRecognizer on Android 12+'],
                ['Permissions', 'Microphone, plus speech recognition before iOS 26', 'Microphone'],
            ],
            'caption' => 'Example transcript. Your app decides when to use the final text.',
            'illustration_label' => 'A partial transcript of “The meeting” becomes “The meeting starts at nine.”',
            'requirements' => 'Requires PHP ^8.3, NativePHP Mobile ^4.10 and a local speech model. Use iOS 18.2+ with Xcode 26+ or Android API 31+ for recognition. Rebuild after registration.',
            'install' => [
                'composer require firstlightui/local-speech:1.0.0-beta2',
                'php artisan native:plugin:register firstlightui/local-speech',
            ],
            'usage' => [
                'file' => 'TranscriptScreen.php',
                'code' => <<<'PHP'
use FirstlightUI\Speech\Facades\Speech;

// Inside the mic button handler:
if ($this->speechId === null) {
    $this->speechId = Speech::start();
} else {
    Speech::stop($this->speechId);
}
PHP,
            ],
            'docs' => [
                'label' => 'Recognise speech on the device',
                'path' => 'how-to/recognise-speech',
            ],
            'github' => 'https://github.com/firstlightui/local-speech',
            'packagist' => 'https://packagist.org/packages/firstlightui/local-speech',
        ],
        [
            'slug' => 'local-ai',
            'name' => 'Local AI',
            'package' => 'firstlightui/local-ai',
            'status' => 'available',
            'summary' => 'Generate text with the model already on the phone: Apple Foundation Models on iOS and Gemini Nano on Android. Prompts and output never leave the device.',
            'description' => 'Local AI uses the operating system’s built-in language model. It doesn’t download a model or run its own inference engine, and it never sends a prompt or its output anywhere. On a device without a supported model it says why, so your app can offer something else.',
            'features' => [
                ['The model the phone already has', 'Apple Foundation Models on iOS, Gemini Nano through ML Kit GenAI on Android.'],
                ['Prompts and chats', 'Generate from one prompt with optional instructions, or continue a conversation, with temperature and a token limit.'],
                ['Streamed output', 'Each chunk of text arrives as an event, then a completed, failed or cancelled event. Cancel a generation at any time.'],
                ['Availability with a reason', 'Tells you whether the model is available, downloadable, downloading or unavailable, and why, such as Apple Intelligence being turned off.'],
                ['Survives navigation', 'Each generation has an ID, so a screen can pick up its text again after the user navigates away and back.'],
            ],
            'platforms' => [
                ['Model', 'Apple Foundation Models', 'Gemini Nano, through the ML Kit GenAI Prompt API'],
                ['Generates on', 'iOS 26 or later on a device with Apple Intelligence turned on', 'Devices that support AICore, with a locked bootloader'],
                ['Installs on', 'iOS 18 or later', 'Android 10 (API 29) or later'],
            ],
            'requirements' => 'Requires PHP 8.3 or later and NativePHP Mobile ^4.6.1. Installs on iOS 18 or later and Android 10 (API 29) or later; generates on iOS 26 with Apple Intelligence, or on an Android device with Gemini Nano.',
            'install' => [
                'composer require firstlightui/local-ai',
                'php artisan native:plugin:register firstlightui/local-ai',
            ],
            'usage' => [
                'file' => 'AskScreen.php',
                'code' => <<<'PHP'
public function ask(): void
{
    if (LocalAI::availability()->isAvailable()) {
        $this->id = LocalAI::generate('Name a cat.')->id;
    }
}

#[On(TextDeltaGenerated::class)]
public function delta(string $id, int $sequence, string $delta): void
{
    $this->answer .= $delta;
}
PHP,
            ],
            'docs' => [
                'label' => 'Generate text on the device',
                'path' => 'how-to/generate-text-on-device',
            ],
            'github' => 'https://github.com/firstlightui/local-ai',
            'packagist' => 'https://packagist.org/packages/firstlightui/local-ai',
        ],
        [
            'slug' => 'custom-tabs',
            'name' => 'Custom Tabs',
            'package' => 'firstlightui/custom-tabs',
            'status' => 'available',
            'summary' => 'Let people choose and reorder your app’s tabs, within the tabs, locks and limits you declare, with a More screen for the rest.',
            'description' => 'Custom Tabs lets the people using your app arrange its tab bar. You declare the tabs once in PHP, lock the ones that must stay put and set how many fit. People drag tabs between the bar and More in a native editor, and their choice is in the bar from the first frame at launch.',
            'features' => [
                ['Declared in PHP', 'Tabs, icons and the default order in one definition, with locked tabs, tabs that start in More, a limit on the bar and Laravel Gates for tabs only some people may see.'],
                ['A native editor', 'Firstlight’s Reorder List with Tab bar and More sections. Dragging works, and so do VoiceOver and TalkBack actions. Nothing changes until Done.'],
                ['The rules on every move', 'A tab dropped into a full bar pushes the last movable tab into More straight away, and locked tabs never move.'],
                ['A More screen', 'Tabs moved out of the bar stay one tap away, with their badges and an Edit button.'],
                ['Saved on the device', 'The choice is kept in a small file on the device, or in your own store if you sync it to an account. Tabs added in a later version find their place on their own.'],
            ],
            'platforms' => [
                ['Tab bar', 'The system tab bar, with Liquid Glass on iOS 26', 'Material 3 navigation bar, or Firstlight’s tab bar'],
                ['Editor', 'An edit-mode SwiftUI list with reorder handles', 'Material 3 rows with drag handles and haptics'],
                ['Accessibility', 'VoiceOver actions: Move up, Move down, Move to More', 'TalkBack actions: Move up, Move down, Move to More'],
            ],
            'screenshots' => [
                ['src' => 'images/plugins/custom-tabs/ios-bar-light.png', 'alt' => 'The tab bar: Home, Inbox with a badge of 3, Calendar, Reports and More'],
                ['src' => 'images/plugins/custom-tabs/ios-editor-light.png', 'alt' => 'The Edit tabs screen: Home locked, Inbox, Calendar and Reports in the tab bar, People and Files in More'],
                ['src' => 'images/plugins/custom-tabs/ios-more-light.png', 'alt' => 'The More screen listing People and Files, with an Edit button'],
            ],
            'requirements' => 'Requires PHP 8.4 or later, Firstlight ^1.2 and NativePHP Mobile ^4.9. PHP only: no native code to register or rebuild beyond Firstlight’s own.',
            'install' => [
                'composer require firstlightui/custom-tabs',
            ],
            'usage' => [
                'file' => 'AppServiceProvider.php',
                'code' => <<<'PHP'
CustomTabs::define('main', fn (TabSet $tabs) => $tabs
    ->tab('home', Tab::link('Home', '/'))->locked()
    ->tab('inbox', Tab::link('Inbox', '/inbox'))
    ->tab('files', Tab::link('Files', '/files'))->inMoreByDefault()
    ->more(Tab::link('More', '/more')));

// In your layout: return CustomTabs::bar('main');
// routes/mobile.php: Route::customTabs('main', TabsLayout::class);
PHP,
            ],
            'docs' => [
                'label' => 'Let people customise their tabs',
                'path' => 'how-to/let-people-customise-tabs',
            ],
            'github' => 'https://github.com/firstlightui/custom-tabs',
            'packagist' => 'https://packagist.org/packages/firstlightui/custom-tabs',
        ],
        [
            'slug' => 'app-shortcuts',
            'name' => 'App Shortcuts',
            'package' => 'firstlightui/app-shortcuts',
            'status' => 'available',
            'summary' => 'Open screens or run PHP from Siri, Spotlight, the Shortcuts app and the app icon’s long-press menu, even when the app is closed.',
            'description' => 'App Shortcuts lets people reach your app from outside it. You declare shortcuts once in a config file: some open a named route, others run a PHP action without opening the app, and Siri or Android says what PHP replied.',
            'features' => [
                ['Declared in config', 'Each shortcut has a stable id, a title, an icon and either a route to open or an action to run.'],
                ['Siri phrases on iOS', 'Up to 10 shortcuts with spoken phrases work in Siri with no setup by the user, and every shortcut appears in Spotlight and the Shortcuts app.'],
                ['The app icon menu', 'Up to 4 shortcuts in the long-press menu on both platforms, which people can pin to the home screen on Android.'],
                ['Runs PHP when closed', 'An action shortcut runs your PHP without opening the app and replies with text the system reads out or shows.'],
                ['Added at runtime', 'Add or remove long-press menu shortcuts while the app runs, such as for recent items.'],
            ],
            'platforms' => [
                ['Spotlight and Shortcuts', 'Every shortcut, also for the Action button', 'None'],
                ['Voice', 'Siri, with phrases', 'None yet'],
                ['App icon menu', 'Up to 4 shortcuts', 'Up to 4 shortcuts, pinnable to the home screen'],
            ],
            'screenshots' => [
                ['src' => 'images/plugins/app-shortcuts/ios-menu-light.png', 'alt' => 'The app icon’s long-press menu: Try haptics, Add a quick post, Open the vault and New post'],
                ['src' => 'images/plugins/app-shortcuts/ios-reply-light.png', 'alt' => 'Spotlight after running Add a quick post with the app closed: “Added a quick post. That’s 3 so far.” and a Done button'],
            ],
            'requirements' => 'Requires PHP 8.4 or later, NativePHP Mobile ^4.9, iOS 18 or later and Android 8 (API 26) or later. Register the plugin, since it adds native code.',
            'install' => [
                'composer require firstlightui/app-shortcuts',
                'php artisan native:plugin:register firstlightui/app-shortcuts',
                'php artisan vendor:publish --tag=app-shortcuts-config',
            ],
            'usage' => [
                'file' => 'config/app-shortcuts.php',
                'code' => <<<'PHP'
'shortcuts' => [
    'new-post' => [
        'title' => 'New post',
        'route' => 'posts.create',
        'icon' => 'square.and.pencil',
        'phrases' => ['New post in ${applicationName}'],
    ],
    'log-water' => [
        'title' => 'Log a glass of water',
        'action' => App\Actions\LogWater::class, // returns the reply
    ],
],
PHP,
            ],
            'docs' => [
                'label' => 'Add Siri and app icon shortcuts',
                'path' => 'how-to/add-app-shortcuts',
            ],
            'github' => 'https://github.com/firstlightui/app-shortcuts',
            'packagist' => 'https://packagist.org/packages/firstlightui/app-shortcuts',
        ],
        [
            'slug' => 'chat',
            'name' => 'Chat',
            'package' => 'firstlightui/chat',
            'status' => 'available',
            'summary' => 'Native one-to-one and group chat on your own Laravel backend, with an offline outbox, receipts, typing, photos and files.',
            'description' => 'Chat gives your app a conversation list and conversation screens built on Firstlight’s Chat and Chat Composer controls. A companion package adds the server side to your Laravel backend, and push goes through the provider you already use.',
            'features' => [
                ['Works offline', 'Screens read a cache on the phone, so they open at once. Messages sent offline wait in an outbox and go out in order.'],
                ['Receipts and typing', 'Sent, delivered and read, with “Read by Sam and 2 others” in groups, and typing shown as it happens.'],
                ['Photos and files', 'Attach from the photo library, the camera or files, with a full-screen photo viewer and the platform preview for files.'],
                ['Your backend', 'firstlightui/chat-server stores conversations and private attachments in your Laravel app. Your code decides who can talk to whom.'],
                ['Your push provider', 'The server hands each new message to a notifier you implement, with unread totals for the app badge.'],
            ],
            'platforms' => [
                ['Transcript', 'A SwiftUI list that opens at the newest message', 'A Jetpack Compose list that opens at the newest message'],
                ['Composer', 'Grows with its text, keeps the keyboard after Send', 'Grows with its text, keeps the keyboard after Send'],
                ['Accessibility', 'VoiceOver reads each message with its sender, time and receipt', 'TalkBack reads each message with its sender, time and receipt'],
            ],
            'screenshots' => [
                ['src' => 'images/plugins/chat/ios-conversation-light.png', 'alt' => 'A group conversation: messages from Priya and Jo, a photo of a waterfall marked Read by Priya Shah and Jo Park, and the message field'],
                ['src' => 'images/plugins/chat/ios-composer-light.png', 'alt' => 'The same conversation with the keyboard open, a reply from Priya just below the last message sent'],
            ],
            'requirements' => 'Requires PHP 8.4 or later, Firstlight ^1.3, NativePHP Mobile ^4.9, iOS 18 or later and Android 8 (API 26) or later. The backend needs Laravel 13 and firstlightui/chat-server; real-time updates need nativephp/mobile-vibe.',
            'install' => [
                'composer require firstlightui/chat',
                'php artisan native:plugin:register firstlightui/chat',
            ],
            'usage' => [
                'file' => 'AppServiceProvider.php',
                'code' => <<<'PHP'
use FirstlightUI\Chat\Facades\Chat;

// CHAT_SERVER_URL points at your backend running firstlightui/chat-server.
Chat::authenticateUsing(fn () => SecureStorage::get('api_token'));
Chat::identifyUsing(fn () => SecureStorage::get('user_id'));

// On sign-out
Chat::forget();
PHP,
            ],
            'docs' => [
                'label' => 'Add chat to your app',
                'path' => 'how-to/add-chat',
            ],
            'github' => 'https://github.com/firstlightui/chat',
            'packagist' => 'https://packagist.org/packages/firstlightui/chat',
        ],
        [
            'slug' => 'live-activities',
            'name' => 'Live Activities',
            'package' => 'firstlightui/live-activities',
            'status' => 'available',
            'summary' => 'Live progress on the lock screen while the app is closed: Live Activities on iOS and Live Updates on Android, with a countdown, private text for a locked phone and buttons that run PHP.',
            'description' => 'Live Activities puts something that is happening right now on the lock screen, such as a place in a queue or a delivery on its way. You start, update and end it from PHP. The system keeps the countdown running with the app closed, and a button runs your PHP in the background without opening the app.',
            'features' => [
                ['Defined once in PHP', 'A title, subtitle, progress, countdown, icon, colour, tap link and up to two buttons, drawn natively on both platforms.'],
                ['Private on a locked phone', 'private() sets the text a locked phone shows instead, so names stay off the lock screen.'],
                ['Buttons that run PHP', 'A button runs an invokable class in the background with the app closed, and queues the press for the next launch when PHP can’t start.'],
                ['Server updates', 'An APNs sender for iOS and Firebase data messages for Android update or end an activity from your backend.'],
            ],
            'platforms' => [
                ['Where it shows', 'The Lock Screen and the Dynamic Island', 'A Live Update: the lock screen, the shade and a status bar chip'],
                ['Progress', 'A progress bar and a countdown the system keeps running', 'ProgressStyle on Android 16 and later, and a countdown'],
                ['While locked', 'The private text, where iOS hides sensitive content', 'Only the private text, locked or unlocked'],
            ],
            'screenshots' => [
                ['src' => 'images/plugins/live-activities/ios-lock-light.webp', 'alt' => 'The iPhone Lock Screen with a Live Activity: 2 ahead of you, Dr Lee, a countdown to 18:46 and a Late noted button'],
                ['src' => 'images/plugins/live-activities/android-lock-light.webp', 'alt' => 'An Android lock screen with a Live Update reading Appointment today, with a Running late button'],
            ],
            'caption' => 'Screenshots from the Firstlight Showcase on iOS and Android.',
            'requirements' => 'Requires PHP 8.4 or later, NativePHP Mobile ^4.9, iOS 18 or later and Android 8 (API 26) or later. Signed iOS builds need an App Store profile for the extension and an export that keeps its entitlements; the guide shows how.',
            'install' => [
                'composer require firstlightui/live-activities',
                'php artisan native:plugin:register firstlightui/live-activities',
                'php artisan vendor:publish --tag=live-activities-config',
            ],
            'usage' => [
                'file' => 'WaitingRoomScreen.php',
                'code' => <<<'PHP'
$activity = LiveActivities::start('waiting-room', Content::make()
    ->title('3 ahead of you')
    ->subtitle('Dr Lee')
    ->private(lockedTitle: 'Appointment today', lockedSubtitle: 'Tap to open')
    ->countdown(now()->addMinutes(15))
    ->link('/visit')
    ->button('Running late', action: 'visits.late', unlock: true));

LiveActivities::end($activity->id);
PHP,
            ],
            'docs' => [
                'label' => 'Add Live Activities',
                'path' => 'how-to/add-live-activities',
            ],
            'github' => 'https://github.com/firstlightui/live-activities',
            'packagist' => 'https://packagist.org/packages/firstlightui/live-activities',
        ],
        [
            'slug' => 'quick-controls',
            'name' => 'Quick Controls',
            'package' => 'firstlightui/quick-controls',
            'status' => 'available',
            'summary' => 'Toggles and buttons in Control Center on iOS and Quick Settings on Android that run PHP while the app is closed.',
            'description' => 'Quick Controls puts your app’s most common actions one swipe away. You declare each control in a config file and point it at an invokable class. A press runs your PHP in the background without opening the app, and the control shows the state and status line PHP returns.',
            'features' => [
                ['Declared in config', 'Toggles and buttons with a title, icon and status line, up to five.'],
                ['Runs PHP when closed', 'A press runs your class in the background and queues for the next launch when PHP can’t start, with the time it was pressed.'],
                ['Unlock first', 'unlock asks for the passcode before a sensitive control runs on a locked phone.'],
                ['Set from anywhere', 'QuickControls::set() changes what a control shows from the app, and Firebase data messages change it from your server.'],
            ],
            'platforms' => [
                ['Where it shows', 'Control Center, and the Lock Screen or Action button if people put it there', 'Quick Settings tiles'],
                ['On a locked phone', 'Asks for the passcode when unlock is set', 'Unlocks first when unlock is set'],
                ['State', 'Shared with the app through an App Group', 'Kept by the tile service'],
            ],
            'screenshots' => [
                ['src' => 'images/plugins/quick-controls/ios-control-center-light.webp', 'alt' => 'iOS Control Center with a Clinic open toggle reading Taking patients and a Start visit button reading Started 13:06'],
                ['src' => 'images/plugins/quick-controls/ios-closed-light.webp', 'alt' => 'The same controls with Clinic open switched off, reading Closed'],
            ],
            'requirements' => 'Requires PHP 8.4 or later, NativePHP Mobile ^4.9, iOS 18 or later and Android 8 (API 26) or later. Signed iOS builds need an App Store profile for the extension and an export that keeps its entitlements; the guide shows how.',
            'install' => [
                'composer require firstlightui/quick-controls',
                'php artisan native:plugin:register firstlightui/quick-controls',
                'php artisan vendor:publish --tag=quick-controls-config',
            ],
            'usage' => [
                'file' => 'config/quick-controls.php',
                'code' => <<<'PHP'
'controls' => [
    'clinic.open' => [
        'type' => 'toggle',
        'title' => 'Clinic open',
        'action' => App\Actions\ToggleClinic::class, // returns a ControlState
        'icon' => 'door.left.hand.open',
        'unlock' => true,
    ],
],
PHP,
            ],
            'docs' => [
                'label' => 'Add Control Center controls and Quick Settings tiles',
                'path' => 'how-to/add-quick-controls',
            ],
            'github' => 'https://github.com/firstlightui/quick-controls',
            'packagist' => 'https://packagist.org/packages/firstlightui/quick-controls',
        ],
        [
            'slug' => 'widgets',
            'name' => 'Widgets',
            'package' => 'firstlightui/widgets',
            'status' => 'available',
            'summary' => 'Home Screen and Lock Screen widgets filled from PHP, with buttons that run PHP while the app is closed.',
            'description' => 'Widgets shows your app’s data on the home screen, and on the iPhone Lock Screen. You fill each widget from PHP with one call, and both platforms draw it from the same template: a value, rows, a countdown, progress and up to two buttons. For a layout of your own, a paid widget plugin or your own native code is the better fit.',
            'features' => [
                ['Filled from PHP', 'Widgets::set() with a title, value, subtitle, up to three rows, progress, a countdown, an icon, a colour and a link.'],
                ['Buttons that run PHP', 'Up to two buttons run an invokable class in the background with the app closed, and queue for the next launch when PHP can’t start.'],
                ['Private on a locked iPhone', 'private() sets the text iOS shows where it hides sensitive widget content.'],
                ['Server updates', 'Firebase data messages change a widget’s content from your backend.'],
            ],
            'platforms' => [
                ['Where it shows', 'Home Screen in small and medium, and the Lock Screen', 'Home screen only'],
                ['Look', 'The system widget style, light and dark', 'Material You colours on Android 12 and later'],
                ['Updates', 'When PHP sets it, within the system’s refresh budget', 'When PHP sets it'],
            ],
            'screenshots' => [
                ['src' => 'images/plugins/widgets/ios-home-light.webp', 'alt' => 'The iPhone Home Screen with medium and small Today widgets: 10:30 · Ana Ruiz, a countdown, 2 waiting · Dr Lee and a Running late button'],
                ['src' => 'images/plugins/widgets/ios-lock-light.webp', 'alt' => 'The iPhone Lock Screen with the Today widget under the clock'],
            ],
            'requirements' => 'Requires PHP 8.4 or later, NativePHP Mobile ^4.9, iOS 18 or later and Android 8 (API 26) or later. Signed iOS builds need an App Store profile for the extension and an export that keeps its entitlements; the guide shows how.',
            'install' => [
                'composer require firstlightui/widgets',
                'php artisan native:plugin:register firstlightui/widgets',
                'php artisan vendor:publish --tag=widgets-config',
            ],
            'usage' => [
                'file' => 'TodayScreen.php',
                'code' => <<<'PHP'
Widgets::set('clinic.today', WidgetContent::make('Today')
    ->value('10:30 · Ana Ruiz')
    ->subtitle('2 waiting · Dr Lee')
    ->row('Ben Cho', '11:00')
    ->private('Appointment today', 'Unlock to see who')
    ->countdown(now()->addMinutes(25))
    ->link('/today')
    ->button('clinic.running-late', 'Running late'));
PHP,
            ],
            'docs' => [
                'label' => 'Add home and lock screen widgets',
                'path' => 'how-to/add-widgets',
            ],
            'github' => 'https://github.com/firstlightui/widgets',
            'packagist' => 'https://packagist.org/packages/firstlightui/widgets',
        ],
        [
            'slug' => 'tailnet',
            'name' => 'Tailnet',
            'package' => 'firstlightui/tailnet',
            'status' => 'available',
            'status_label' => 'Beta',
            'summary' => 'Reach private servers over Tailscale on iOS and ARM64 Android. Join by browser, QR code or auth key.',
            'description' => 'Reach private servers from your mobile app without exposing them to the public internet. Choose which Laravel HTTP requests travel over your Tailscale network, from calls to an internal API to health checks on a staging server.',
            'features' => [
                ['No extra app', 'The node runs inside your app. You don’t need to install the Tailscale app or approve a device VPN.'],
                ['Choose each request', 'Pass the local SOCKS5 proxy to Laravel’s HTTP client. The node resolves MagicDNS names, so you can use a server name instead of an IP address.'],
                ['Sign in on either phone', 'Open the link in this phone’s browser or generate a QR code locally for another phone to scan. The account that signs in normally owns the node. Device approval is separate.'],
                ['Connect with a key', 'Your backend can supply a single-use auth key instead. The app reuses its saved identity on later launches.'],
                ['Beta limits', 'The node runs with the app, without a background service. A live join and a private request on a phone still need verification.'],
            ],
            'platforms' => [
                ['In-app node', 'TailscaleKit on iOS 18.1 or later', 'tsnet on ARM64 only, API 26 or higher'],
                ['With Firstlight UI', 'iOS 18.2 or later', 'Android 10 (API 29) or later'],
                ['Native build', 'Swift Package Manager downloads TailscaleKit', 'NativePHP downloads the prebuilt ARM64 library'],
            ],
            'caption' => 'Example request path. Tailnet supplies the connection, not a screen.',
            'illustration_label' => 'A Laravel health check passes through the app’s Tailscale node to a private API server.',
            'requirements' => 'Requires PHP ^8.4 and NativePHP Mobile ^4.6.1. The example needs cURL with SOCKS5 support. Rebuild after registration. When upgrading on iOS, save native customisations and run php artisan native:install ios first. Both platforms verify prebuilt libraries from GitHub Releases. No Go or extra NDK setup required.',
            'install' => [
                'composer require firstlightui/tailnet:1.0.0-beta3',
                'php artisan native:plugin:register firstlightui/tailnet',
            ],
            'usage' => [
                'file' => 'ServerScreen.php',
                'code' => <<<'PHP'
use FirstlightUI\Tailnet\Facades\Tailnet;
use Illuminate\Support\Facades\Http;

// In Refresh, after the node has started:
$proxy = Tailnet::proxyUrl();
if ($proxy === null) {
    return;
}

$response = Http::withOptions(['proxy' => $proxy])
    ->withoutRedirecting()
    ->get('https://api.example.ts.net/health');
PHP,
            ],
            'docs' => [
                'label' => 'Reach a private API over Tailscale',
                'path' => 'how-to/reach-a-private-api',
            ],
            'github' => 'https://github.com/firstlightui/tailnet',
            'packagist' => 'https://packagist.org/packages/firstlightui/tailnet',
        ],
    ],
];
