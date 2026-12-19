<?php
// Demo hosting settings. Render provides RENDER_EXTERNAL_URL, e.g. https://jeeltayibeen-demo.onrender.com
return [
    'origin' => rtrim(getenv('RENDER_EXTERNAL_URL') ?: getenv('PUBLIC_ORIGIN') ?: 'https://jeeltayibeen-demo.onrender.com', '/'),
    'storage' => '/var/jeel',
];
