<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

header('Location: ' . localized_url('it'), true, 302);
exit;
