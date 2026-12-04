<?php
// One-off: apply the dash-only cleanup to projects already imported.
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
foreach (App\Models\Project::whereNotNull('legacy_id')->get() as $p) {
    $t = preg_replace('#<p>(\s|&nbsp;|-|<br\s*/?>)*</p>#i', '', (string) $p->body);
    if (trim(strip_tags(str_replace('&nbsp;', ' ', $t)), " -\n\r\t") === '') $t = null;
    $p->update(['body' => $t]);
    echo $p->title.': '.($t ? strlen($t).' chars' : 'empty').PHP_EOL;
}
