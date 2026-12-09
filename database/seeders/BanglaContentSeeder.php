<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\TeamDepartment;
use App\Models\TeamMember;
use App\Support\Locale;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

/**
 * Bangla versions of the existing site content + settings text.
 * Safe to re-run (also on the live server): it only fills Bangla fields that are still EMPTY and never
 * touches English or anything the client already translated. Matching is by the current English text.
 *   php artisan db:seed --class=BanglaContentSeeder --force
 */
class BanglaContentSeeder extends Seeder
{
    private const SERVICE_BODY_2 = '<p>প্রতিটি প্রজেক্ট শুরু হয় আপনার সাইটে বা আমাদের স্টুডিওতে একটি আলোচনার মাধ্যমে। এরপর আমরা লেআউট ও থ্রিডি ভিউ তৈরি করি, স্বচ্ছ বাজেট ঠিক করি এবং আমাদের নিজস্ব আর্কিটেক্ট, ইঞ্জিনিয়ার ও কারিগরদের টিম দিয়ে কাজ সম্পন্ন করি — ফলে কনসেপ্ট থেকে হস্তান্তর পর্যন্ত আপনি একটি দায়বদ্ধ পার্টনারের সাথেই কাজ করেন।</p>';

    public function run(): void
    {
        $this->settings();

        $this->rows(Service::class, 'title', [
            'Residential Interior' => ['title' => 'আবাসিক ইন্টেরিয়র',
                'excerpt' => 'অ্যাপার্টমেন্ট, ডুপ্লেক্স ও পারিবারিক বাড়ি — আপনি আসলে যেভাবে থাকেন সেভাবে পরিকল্পিত। আগে স্টোরেজ, আলো ও চলাচল, তারপর আপনার পছন্দের ফিনিশ।',
                'features' => ['স্পেস প্ল্যানিং ও ফার্নিচার লেআউট', 'কাস্টম কিচেন ও ওয়ার্ডরোব', 'ফলস সিলিং ও লাইটিং ডিজাইন', 'টার্নকি কাজ ও হস্তান্তর']],
            'Office & Corporate Interior' => ['title' => 'অফিস ও কর্পোরেট ইন্টেরিয়র',
                'excerpt' => 'এমন কর্মস্থল যা আপনার ব্র্যান্ড তুলে ধরে এবং টিমকে মনোযোগী রাখে — ছোট স্টার্ট-আপ স্যুট থেকে বহুতল কর্পোরেট অফিস ও বায়িং হাউস পর্যন্ত।',
                'features' => ['ওয়ার্কস্টেশন ও মিটিং-রুম পরিকল্পনা', 'ব্র্যান্ড অনুযায়ী রিসেপশন ডিজাইন', 'অ্যাকুস্টিক ও লাইটিং সমাধান', 'ধাপে ধাপে কাজ, কাজের ক্ষতি কম']],
            'Restaurant & Café' => ['title' => 'রেস্টুরেন্ট ও ক্যাফে',
                'excerpt' => 'আবহময় ডাইনিং স্পেস — রুফটপ ক্যাফে, রেস্টুরেন্ট ও লাউঞ্জ, অতিথির অভিজ্ঞতা ও দক্ষ সার্ভিসের কথা ভেবে ডিজাইন করা।',
                'features' => ['কনসেপ্ট ও মুড ডেভেলপমেন্ট', 'কিচেন ও সার্ভিস ফ্লো', 'অ্যাম্বিয়েন্ট ও ফিচার লাইটিং', 'টেকসই, সহজে পরিষ্কারযোগ্য উপকরণ']],
            'Showroom & Commercial' => ['title' => 'শোরুম ও বাণিজ্যিক',
                'excerpt' => 'রিটেইল ও শোরুম ইন্টেরিয়র যা ক্রেতাকে পথ দেখায় এবং পণ্যকে উজ্জ্বল করে তোলে — আপনার ব্র্যান্ড গাইডলাইন মেনে ডিজাইন করা।',
                'features' => ['কাস্টমার জার্নি লেআউট', 'ডিসপ্লে ও সাইনেজ সমন্বয়', 'ব্র্যান্ড-সম্মত খুঁটিনাটি', 'দ্রুত ডেলিভারি']],
            'Architecture & 2D/3D Design' => ['title' => 'আর্কিটেকচার ও 2D/3D ডিজাইন',
                'excerpt' => 'আর্কিটেকচারাল পরিকল্পনা, বিস্তারিত 2D ড্রয়িং ও বাস্তবসম্মত 3D ভিজ্যুয়ালাইজেশন — যাতে নির্মাণ শুরুর আগেই প্রতিটি সিদ্ধান্ত নেওয়া যায়।',
                'features' => ['আর্কিটেকচারাল ও স্ট্রাকচারাল ড্রয়িং', 'বাস্তবসম্মত 3D রেন্ডার ও ওয়াকথ্রু', 'ম্যাটেরিয়াল ও কালার বোর্ড', 'BOQ ও খরচের হিসাব']],
            'Renovation & Rooftop' => ['title' => 'রেনোভেশন ও রুফটপ',
                'excerpt' => 'পুরনো স্পেসকে দিন নতুন জীবন — রুফটপ গার্ডেন, সুইমিং পুল, কমিউনিটি হল ও সম্পূর্ণ রেনোভেশন, আমাদের নিজস্ব টিম দিয়ে।',
                'features' => ['সিভিল, প্লাম্বিং ও ইলেকট্রিক্যাল কাজ', 'ওয়াটারপ্রুফিং ও রুফটপ ল্যান্ডস্কেপিং', 'কাঠের কাজ, রং ও টাইলস', 'নিজস্ব ইঞ্জিনিয়ারদের তত্ত্বাবধানে']],
        ], function (array $bn) {
            // body = summary paragraph + the shared second paragraph
            return $bn + ['body' => '<p>'.$bn['excerpt'].'</p>'.self::SERVICE_BODY_2];
        });

        $this->rows(HeroSlide::class, 'title', [
            'Rooms with character' => ['eyebrow' => 'আবাসিক', 'title' => 'চরিত্রময় ঘর', 'subtitle' => 'আপনি আসলে যেভাবে থাকেন, সেভাবে পরিকল্পিত বাড়ি।', 'button_text' => 'আমাদের কাজ দেখুন'],
            'Offices people want to come to' => ['eyebrow' => 'কর্মস্থল', 'title' => 'যে অফিসে আসতে মন চায়', 'subtitle' => 'ফিট-আউট যা আপনার ব্র্যান্ডকে প্রতিটি কোণে পৌঁছে দেয়।', 'button_text' => 'আমাদের কাজ দেখুন'],
            'Drawn and built in-house' => ['eyebrow' => 'হসপিটালিটি', 'title' => 'নিজেরাই আঁকি, নিজেরাই গড়ি', 'subtitle' => 'প্রথম স্কেচ থেকে শেষ স্ক্রু পর্যন্ত একই টিম।', 'button_text' => 'আমাদের কাজ দেখুন'],
        ]);

        $this->rows(ProjectCategory::class, 'name', [
            'Architecture' => ['name' => 'আর্কিটেকচার'], 'Rooftop' => ['name' => 'রুফটপ'], 'Group Beaumanoir' => ['name' => 'গ্রুপ বোমানোয়ার'],
            'Office' => ['name' => 'অফিস'], 'Residence' => ['name' => 'রেসিডেন্স'], 'Restaurant' => ['name' => 'রেস্টুরেন্ট'],
        ]);
        $this->rows(PostCategory::class, 'name', ['Design Tips' => ['name' => 'ডিজাইন টিপস']]);
        $this->rows(TeamDepartment::class, 'name', [
            'Founder & Leadership' => ['name' => 'প্রতিষ্ঠাতা ও নেতৃত্ব'], 'Senior Advisors' => ['name' => 'সিনিয়র উপদেষ্টা'], 'Architects' => ['name' => 'আর্কিটেক্ট'],
            'Engineers' => ['name' => 'ইঞ্জিনিয়ার'], 'Management' => ['name' => 'ম্যানেজমেন্ট'], 'Operations' => ['name' => 'অপারেশনস'],
        ]);

        $projects = [
            'Cafe Iramoon Rooftop Mirpur 60 Feet' => 'ক্যাফে ইরামুন রুফটপ, মিরপুর ৬০ ফিট',
            'Group Beaumanoir Banani' => 'গ্রুপ বোমানোয়ার, বনানী',
            'Office Project King Air Aviation' => 'অফিস প্রজেক্ট — কিং এয়ার এভিয়েশন',
            'Residence Bashundhara' => 'রেসিডেন্স, বসুন্ধরা',
            'Residence Basila City Housing' => 'রেসিডেন্স, বসিলা সিটি হাউজিং',
            'Residence Iqbal Road' => 'রেসিডেন্স, ইকবাল রোড',
            'Residence Project Uttara' => 'রেসিডেন্স প্রজেক্ট, উত্তরা',
            'Restaurant' => 'রেস্টুরেন্ট',
            'Rooftop Swimming Pool, Gardening And Community Hall' => 'রুফটপ সুইমিং পুল, গার্ডেনিং ও কমিউনিটি হল',
        ];
        $this->rows(Project::class, 'title', array_map(fn ($bn) => ['title' => $bn, 'excerpt' => $bn.' — এসএস ইন্টেরিয়র স্টুডিওর ইন্টেরিয়র ডিজাইন ও বাস্তবায়ন।'], $projects));

        $this->rows(TeamMember::class, 'name', [
            'Saidur Rahman' => ['name' => 'সাইদুর রহমান'], 'Tansen Alam' => ['name' => 'তানসেন আলম', 'qualifications' => ['আর্কিটেক্ট, তিতাস গ্যাস টিডিসিএল', 'খণ্ডকালীন শিক্ষক, এইউএসটি', 'এম.আর্ক (বুয়েট), বি.আর্ক (বুয়েট)']],
            'Md. Selim Ahmed' => ['name' => 'মো. সেলিম আহমেদ'], 'Tasmia Jaman' => ['name' => 'তাসমিয়া জামান', 'qualifications' => ['বি.আর্ক (কেএমইউ)', 'সদস্য আইএবি: J-039']],
            'Abdullahil Hadi' => ['name' => 'আব্দুল্লাহিল হাদি', 'qualifications' => ['বি.আর্ক (কেইউ)']], 'Farjana Sarkar' => ['name' => 'ফারজানা সরকার', 'qualifications' => ['বি.আর্ক (হাবিপ্রবি)']],
            'Mursheduzzaman' => ['name' => 'মুরশেদুজ্জামান', 'qualifications' => ['বি.আর্ক']], 'Kamruzzaman Antor' => ['name' => 'কামরুজ্জামান অন্তর', 'qualifications' => ['বি.আর্ক']],
            'Gazi Nazmul Haque' => ['name' => 'গাজী নাজমুল হক', 'qualifications' => ['আর্কিটেক্ট, তিতাস গ্যাস টিডিসিএল', 'বিএসসি (সিভিল)', 'এমএসসি (সিভিল)']],
            'Md. Moniruzzaman' => ['name' => 'মো. মনিরুজ্জামান', 'qualifications' => ['বিএসসি (সিভিল)']], 'Ferdous Kabir Himel' => ['name' => 'ফেরদৌস কবির হিমেল', 'qualifications' => ['বিএসসি (সিভিল)']],
            'Md. Faysal Hossain' => ['name' => 'মো. ফয়সাল হোসেন', 'qualifications' => ['বিএসসি (ইইই)']], 'Md. Jahirul Islam' => ['name' => 'মো. জহিরুল ইসলাম', 'qualifications' => ['বিএসসি (ইইই)']],
            'Mehedi Hasan' => ['name' => 'মেহেদী হাসান', 'qualifications' => ['বিএ, এমএ (ঢাকা বিশ্ববিদ্যালয়)']], 'Sagor Ahmed' => ['name' => 'সাগর আহমেদ'], 'Pranto' => ['name' => 'প্রান্ত'],
            'Sumon Miah' => ['name' => 'সুমন মিয়া'], 'Moshur Ahmed' => ['name' => 'মশুর আহমেদ'], 'Juwel Ahmed' => ['name' => 'জুয়েল আহমেদ'], 'Khairul Islam' => ['name' => 'খায়রুল ইসলাম'],
            'Shahabuddin' => ['name' => 'শাহাবুদ্দিন'], 'Sumon Ahmed' => ['name' => 'সুমন আহমেদ'], 'Jabed Ahmed' => ['name' => 'জাবেদ আহমেদ'], 'Monir' => ['name' => 'মনির'],
        ]);
        // Designations + the two "Md. Selim Ahmed" rows (different qualifications) by English designation / text.
        $this->rows(TeamMember::class, 'designation', array_map(fn ($d) => ['designation' => $d], [
            'Founder & CEO' => 'প্রতিষ্ঠাতা ও সিইও', 'Senior Advisor' => 'সিনিয়র উপদেষ্টা', 'Principal Architect' => 'প্রিন্সিপাল আর্কিটেক্ট',
            'Associate Architect' => 'অ্যাসোসিয়েট আর্কিটেক্ট', 'Structural Engineer' => 'স্ট্রাকচারাল ইঞ্জিনিয়ার', 'Civil Engineer' => 'সিভিল ইঞ্জিনিয়ার',
            'Mechanical Engineer' => 'মেকানিক্যাল ইঞ্জিনিয়ার', 'Head of Management' => 'ম্যানেজমেন্ট প্রধান', 'Manager' => 'ম্যানেজার',
            'Assistant Manager' => 'সহকারী ম্যানেজার', 'Supervisor (Project)' => 'সুপারভাইজার (প্রজেক্ট)', 'Supervisor (Carpenter)' => 'সুপারভাইজার (কাঠমিস্ত্রি)',
            'Supervisor (Thai & Plumbing)' => 'সুপারভাইজার (থাই ও প্লাম্বিং)', 'Supervisor (Paint)' => 'সুপারভাইজার (রং)',
            'Supervisor (Civil & Structural)' => 'সুপারভাইজার (সিভিল ও স্ট্রাকচারাল)', 'Supervisor (Paint & Hardware)' => 'সুপারভাইজার (রং ও হার্ডওয়্যার)',
            'Supervisor (Electric)' => 'সুপারভাইজার (ইলেকট্রিক)', 'Supervisor (Tiles & Granite)' => 'সুপারভাইজার (টাইলস ও গ্রানাইট)',
        ]));
        foreach (TeamMember::where('name', 'Md. Selim Ahmed')->get() as $m) {
            $q = collect($m->qualifications ?? [])->map(fn ($x) => ['Architect B (Arch)' => 'আর্কিটেক্ট (বি.আর্ক)', 'Architect (B.Arch)' => 'আর্কিটেক্ট (বি.আর্ক)', 'Member IAB: A-256' => 'সদস্য আইএবি: A-256'][$x] ?? $x)->all();
            $this->fill($m, ['qualifications' => $q]);
        }

        $this->rows(Post::class, 'title', [
            '5 ways to make a small Dhaka apartment feel bigger' => [
                'title' => 'ঢাকার ছোট অ্যাপার্টমেন্টকে বড় দেখানোর ৫টি উপায়',
                'excerpt' => 'ছোট ফ্ল্যাটে কোনো একটি ফার্নিচারের চেয়ে আলো, স্টোরেজ আর সংযত রঙের ব্যবহার অনেক বেশি কাজ করে।',
                'body' => '<p>শহরের বেশিরভাগ অ্যাপার্টমেন্টে একই সমস্যা: জায়গা কম, জিনিস বেশি। নতুন কিছু কেনার আগে এই পাঁচটি কৌশল চেষ্টা করুন।</p><h2>১. দেয়ালেই স্টোরেজ পরিকল্পনা করুন</h2><p>ফুল-হাইট ওয়ার্ডরোব আর বিল্ট-ইন নিশ মেঝে খালি রাখে এবং সিলিং উঁচু দেখায়।</p><h2>২. রঙের প্যালেট শান্ত রাখুন</h2><p>সব রুমে দুই-তিনটি বেস টোন রাখলে পুরো বাসা একটানা একটি স্পেসের মতো লাগে।</p><h2>৩. লাইটিং স্তরে স্তরে সাজান</h2><p>একটি উজ্জ্বল টিউবলাইটের বদলে নরম অ্যাম্বিয়েন্ট আলো, টাস্ক লাইট আর এক-দুটি অ্যাকসেন্ট লাইট মিলিয়ে ব্যবহার করুন।</p><h2>৪. পা-ওয়ালা ফার্নিচার বেছে নিন</h2><p>সোফা ও ক্যাবিনেটের নিচে মেঝে দেখা গেলে রুম বড় মনে হয়।</p><h2>৫. আয়না ভেবেচিন্তে ব্যবহার করুন</h2><p>আয়না দেয়ালের দিকে নয়, জানালার দিকে রাখুন — তাহলে আলো আর দৃশ্য দুটোই ঘরে আসবে।</p>',
            ],
            'What to expect from an office fit-out, step by step' => [
                'title' => 'অফিস ফিট-আউটে ধাপে ধাপে যা যা হয়',
                'excerpt' => 'সময়সীমা, অনুমোদন ও সিদ্ধান্তগুলোর পরিষ্কার ধারণা — যাতে নতুন স্পেস তৈরির সময়ও আপনার টিম কাজ চালিয়ে যেতে পারে।',
                'body' => '<p>অফিস ফিট-আউট আসলে ধারাবাহিক কিছু সিদ্ধান্ত। আমরা সাধারণত যেভাবে সাজাই:</p><h2>ব্রিফ ও সার্ভে</h2><p>আমরা জায়গা মাপি, ভবনের নিয়ম দেখি এবং জনবল, ভবিষ্যৎ বৃদ্ধি ও ব্র্যান্ড সম্পর্কে বুঝে নিই।</p><h2>লেআউট ও থ্রিডি</h2><p>মনোযোগী কাজ, সহযোগিতা ও মিটিংয়ের জন্য জোন ভাগ, তারপর গুরুত্বপূর্ণ জায়গাগুলোর থ্রিডি ভিউ।</p><h2>বাজেট ও সময়সূচি</h2><p>কাজ শুরুর আগেই স্বচ্ছ BOQ এবং ধাপে ধাপে সময়সূচি চূড়ান্ত করা।</p><h2>বাস্তবায়ন</h2><p>সিভিল, এমইপি, কাঠের কাজ ও ফিনিশিং — সবই আমাদের নিজস্ব তত্ত্বাবধানে থাকা টিম দিয়ে।</p><h2>হস্তান্তর</h2><p>ওয়াকথ্রু, ত্রুটির তালিকা সমাধান এবং অ্যাজ-বিল্ট ডকুমেন্টেশন।</p>',
            ],
            'Choosing materials that survive Bangladesh’s humidity' => [
                'title' => 'বাংলাদেশের আর্দ্রতায় টেকে এমন উপকরণ বাছাই',
                'excerpt' => 'বোর্ড, ফিনিশ ও হার্ডওয়্যারের সঠিক পছন্দ, যাতে কিচেন, বাথরুম ও ওয়ার্ডরোব প্রতি বর্ষাতেও নতুনের মতো থাকে।',
                'body' => '<p>এদেশে ইন্টেরিয়রের নীরব শত্রু হলো আর্দ্রতা। শুরুতেই সঠিক পছন্দ বছরের পর বছর মেরামতের খরচ বাঁচায়।</p><h2>বোর্ড</h2><p>কিচেন ও বাথরুমে আর্দ্রতা-প্রতিরোধী বোর্ড ব্যবহার করুন এবং প্রতিটি কাটা প্রান্ত সিল করুন।</p><h2>ফিনিশ</h2><p>কাঁচা ভিনিয়ারের চেয়ে ল্যামিনেট ও পিইউ ফিনিশ আর্দ্রতা অনেক ভালো সহ্য করে।</p><h2>হার্ডওয়্যার</h2><p>স্টেইনলেস বা কোটেড কবজা ও চ্যানেল ব্যবহার করলে মরিচা ধরে না, দরজাও ঝুলে পড়ে না।</p><h2>বাতাস চলাচল</h2><p>বন্ধ, স্যাঁতসেঁতে ক্যাবিনেটে কোনো উপকরণই টেকে না — ডিজাইনেই বাতাস চলাচলের ব্যবস্থা রাখুন।</p>',
            ],
        ]);
    }

    /** Fill Bangla for rows whose English $matchField equals a key of $map. */
    private function rows(string $model, string $matchField, array $map, ?callable $expand = null): void
    {
        foreach ($map as $en => $bn) {
            foreach ($model::where($matchField, $en)->get() as $row) {
                $this->fill($row, $expand ? $expand($bn) : $bn);
            }
        }
    }

    private function fill($row, array $bn): void
    {
        $tr = is_array($row->translations) ? $row->translations : [];
        $cur = is_array($tr['bn'] ?? null) ? $tr['bn'] : [];
        foreach ($bn as $k => $v) {
            if (! Locale::filled($cur[$k] ?? null)) {
                $cur[$k] = $v;
            }
        }
        $tr['bn'] = $cur;
        $row->translations = $tr;
        $row->saveQuietly();
    }

    private function settings(): void
    {
        $bn = [
            'general' => ['site_name' => 'এসএস ইন্টেরিয়র স্টুডিও', 'tagline' => 'ইন্টেরিয়র আর্কিটেকচার ও নির্মাণ, ঢাকা'],
            'contact' => [
                'address' => '১৭/৩০, শেরশাহ সূরি রোড, মোহাম্মদপুর, ঢাকা-১২০৭',
                'hours' => [
                    ['day' => 'সোমবার – শুক্রবার', 'time' => 'সকাল ৯:০০ – বিকাল ৫:০০'],
                    ['day' => 'শনিবার', 'time' => 'সকাল ১০:০০ – সন্ধ্যা ৬:০০'],
                    ['day' => 'রবিবার', 'time' => 'বন্ধ'],
                ],
            ],
            'seo' => [
                'title' => 'এসএস ইন্টেরিয়র স্টুডিও — ঢাকায় ইন্টেরিয়র ডিজাইন ও নির্মাণ',
                'description' => 'এসএস ইন্টেরিয়র স্টুডিও ঢাকাজুড়ে আবাসিক, অফিস, রেস্টুরেন্ট ও বাণিজ্যিক ইন্টেরিয়র ডিজাইন ও নির্মাণ করে — কনসেপ্ট ও থ্রিডি লেআউট থেকে টার্নকি হস্তান্তর পর্যন্ত।',
            ],
            'home' => [
                'hero_title' => 'চরিত্রময় *ঘর*, বসবাসের জন্যই গড়া।',
                'hero_text' => 'ঢাকার একটি আর্কিটেকচার-ভিত্তিক ইন্টেরিয়র স্টুডিও। আমরা বাড়ি, কর্মস্থল ও হসপিটালিটি স্পেস পরিকল্পনা করি, আঁকি ও তৈরি করি — প্রতিটি সাইটে আমাদের নিজস্ব ইঞ্জিনিয়ার ও কারিগর নিয়ে।',
                'about_eyebrow' => 'স্টুডিও',
                'about_title' => '*প্রথম স্কেচ* থেকে শেষ স্ক্রু পর্যন্ত একই টিম।',
                'about_text' => 'আর্কিটেক্ট, স্ট্রাকচারাল, সিভিল ও মেকানিক্যাল ইঞ্জিনিয়ার, প্রজেক্ট ম্যানেজার ও দক্ষ কারিগর — সবাই এক ছাদের নিচে। মানে একটি বাজেট, একটি সময়সূচি এবং ফলাফলের জন্য একটি দায়বদ্ধ টিম — হাতবদল নেই, অপ্রত্যাশিত কিছু নেই।',
                'about_points' => ['নিজস্ব আর্কিটেক্ট ও ইঞ্জিনিয়ার', 'নিজস্ব কাঠ, রং ও এমইপি টিম', 'নির্দিষ্ট বাজেট, সবার জানা সময়সূচি', 'প্রতিদিন সাইট তত্ত্বাবধান'],
                'stats' => [
                    ['value' => '২০১৯', 'label' => 'স্টুডিও প্রতিষ্ঠা'],
                    ['value' => '২৫০+', 'label' => 'সম্পন্ন স্পেস'],
                    ['value' => '৪২০+', 'label' => 'সন্তুষ্ট ক্লায়েন্ট'],
                    ['value' => '২৫+', 'label' => 'টিমের সদস্য'],
                ],
                // 2026-12-09: 6-step process (old 4 steps শোনা/আঁকা/গড়া/হস্তান্তর in git history).
                'process_title' => ProcessStepsSeeder::BN['process_title'],
                'process_intro' => ProcessStepsSeeder::BN['process_intro'],
                'process' => ProcessStepsSeeder::BN['process'],
                'cta_title' => 'জায়গা আছে? চলুন এ নিয়ে *কথা* বলি।',
                'cta_text' => 'প্রথম পরামর্শ ফ্রি — আমাদের স্টুডিওতে বা আপনার সাইটে।',
                'why_title' => 'ক্লায়েন্টরা কেন *আমাদের বেছে নেন*',
                'why_items' => [
                    ['title' => 'ডিজাইন + নির্মাণ, একই টিম', 'text' => 'আলাদা আলাদা ঠিকাদার সামলানোর ঝামেলা নেই — প্রথম দিন থেকেই আমাদের আর্কিটেক্ট ও কারিগররা একসাথে কাজ করেন।'],
                    ['title' => 'শুরুতেই পরিষ্কার বাজেট', 'text' => 'কাজ শুরুর আগেই খাতওয়ারি কোটেশন, তাই পরে অপ্রত্যাশিত খরচ নেই।'],
                    ['title' => 'তৈরির আগে থ্রিডি', 'text' => 'আপনার রুম বাস্তবসম্মত থ্রিডিতে দেখুন এবং কিছু বানানোর আগেই প্রতিটি ফিনিশ অনুমোদন করুন।'],
                    ['title' => 'নিজস্ব ওয়ার্কশপ ও টিম', 'text' => 'কাঠের কাজ, রং ও এমইপি — আমাদের নিজেদের লোক দিয়ে, তাই মানের নিশ্চয়তা দিতে পারি।'],
                    ['title' => 'প্রতিদিন সাইট তত্ত্বাবধান', 'text' => 'প্রতিদিন সাইটে একজন ইঞ্জিনিয়ার এবং আপনার ফোনে নিয়মিত অগ্রগতির আপডেট।'],
                    ['title' => 'হস্তান্তরের পরেও সাপোর্ট', 'text' => 'চাবি বুঝিয়ে দেওয়ার পরেও মেরামত বা পরিবর্তনের জন্য আমরা পাশে থাকি।'],
                ],
                'faq' => [
                    ['q' => 'একটি ইন্টেরিয়র প্রজেক্টে কত খরচ হয়?', 'a' => 'এটি আকার, উপকরণ ও কাজের পরিধির ওপর নির্ভর করে। ফ্রি সাইট ভিজিটের পর আমরা খাতওয়ারি কোটেশন দিই, যাতে আপনি পরিষ্কার হিসাব দেখে সিদ্ধান্ত নিতে পারেন।'],
                    ['q' => 'সাধারণত একটি প্রজেক্টে কত সময় লাগে?', 'a' => 'একটি অ্যাপার্টমেন্টে ডিজাইন অনুমোদন থেকে হস্তান্তর পর্যন্ত সাধারণত ৬–১০ সপ্তাহ লাগে; অফিস ও রেস্টুরেন্টে আয়তন ও জটিলতার ওপর নির্ভর করে।'],
                    ['q' => 'কাজ শুরুর আগে কি ডিজাইন দেখান?', 'a' => 'হ্যাঁ। আপনি 2D প্ল্যান ও 3D ভিউ পাবেন, এবং আপনার অনুমোদনের পরেই আমরা কাজ শুরু করি।'],
                    ['q' => 'ঢাকার বাইরে কি কাজ করেন?', 'a' => 'হ্যাঁ, আমরা সারা বাংলাদেশে প্রজেক্ট নিই। আপনার লোকেশন ও প্রয়োজন জানিয়ে যোগাযোগ করুন।'],
                    ['q' => 'প্রথম পরামর্শ কি সত্যিই ফ্রি?', 'a' => 'হ্যাঁ — আমাদের স্টুডিওতে বা আপনার সাইটে প্রথম মিটিংয়ে কোনো খরচ নেই, কোনো বাধ্যবাধকতাও নেই।'],
                ],
            ],
            'footer' => [
                'about' => 'ঢাকায় বাড়ি ও ব্যবসার জন্য ইন্টেরিয়র ডিজাইন, আর্কিটেকচার ও টার্নকি ফিট-আউট।',
                'copyright' => '© {year} এসএস ইন্টেরিয়র স্টুডিও। সর্বস্বত্ব সংরক্ষিত।',
                'credit_text' => 'ডেভেলপ করেছে RotexIT',
            ],
        ];

        // Only fill what's still empty (item by item for lists), keep the client's own Bangla.
        $stored = SiteSettings::translations()['bn'] ?? [];
        $merge = function ($cur, $new) use (&$merge) {
            if (is_array($new)) {
                $cur = is_array($cur) ? $cur : [];
                foreach ($new as $k => $v) {
                    $cur[$k] = $merge($cur[$k] ?? null, $v);
                }

                return $cur;
            }

            return Locale::filled($cur) ? $cur : $new;
        };
        SiteSettings::putTranslations('bn', $merge($stored, $bn));
    }
}
