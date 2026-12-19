<?php
// Builds the demo database at image build time. The admin password is random and never stored in clear.
declare(strict_types=1);
require '/var/www/html/app/bootstrap.php';
query('INSERT INTO users(name, password, admin) VALUES (?, ?, 1)', ['demo-admin', password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT)]);
$credit = ' · Blender Foundation · CC BY';
$titles = [
    'spacetoon/1.mp4' => 'Big Buck Bunny (1)', 'spacetoon/2.mp4' => 'Big Buck Bunny (2)', 'spacetoon/3.mp4' => 'Big Buck Bunny (3)',
    'mbc3/1.mp4' => 'Elephants Dream (1)', 'mbc3/2.mp4' => 'Elephants Dream (2)',
    'Arteenz/1.mp4' => 'Tears of Steel (1)', 'Arteenz/2.mp4' => 'Tears of Steel (2)',
    'spacepower/1.mp4' => 'Sintel · Trailer', 'spacepower/2.mp4' => 'Big Buck Bunny · Trailer', 'spacepower/3.mp4' => 'Big Buck Bunny (4)',
];
foreach ($titles as $file => $title) {
    query('INSERT INTO video_options(file, title, hidden) VALUES (?, ?, 0)', [$file, $title . $credit]);
}
putSetting('cms', json_encode([
    'access' => 'public', 'version' => 'v2', 'switcher' => true, 'copyVersion' => 2,
    'news' => "نسخة تجريبية عامة من تلفاز جيل الطيبين · الكود المصدري على GitHub: jeeltayibeen/jeeltayibeen\nالفيديوهات المعروضة أفلام حرة من مؤسسة Blender بترخيص CC BY",
], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
putSetting('tv_access', 'public');
echo "demo database ready\n";
