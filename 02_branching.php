<?php
$role = $_GET['role'] ?? 'guest';
$day = $_GET['day'] ?? 'Mon';
$code = (int)($_GET['code'] ?? 200);
$lang = $_GET['lang'] ?? 'en';

$msg = [
  'en' => [
    'welcome_admin'  => 'Welcome, admin',
    'welcome_editor' => 'Welcome, editor',
    'welcome_user'   => 'Welcome, user',
    'weekend'        => 'Enjoy your weekend!',
    'work'           => 'Back to work.',
    'okish'          => 'OKish',
    'bad'            => 'Bad Request',
    'unauth'         => 'Not Authorized',
    'nf'             => 'Not Found',
    'unknown'        => 'Unknown'
  ],
  'fr' => [
    'welcome_admin'  => 'Bienvenue, admin',
    'welcome_editor' => 'Bienvenue, éditeur',
    'welcome_user'   => 'Bienvenue, utilisateur',
    'weekend'        => 'Bon week-end !',
    'work'           => 'Au travail.',
    'okish'          => 'D’accord',
    'bad'            => 'Mauvaise requête',
    'unauth'         => 'Non autorisé',
    'nf'             => 'Introuvable',
    'unknown'        => 'Inconnu'
  ]
];
$T = $msg[$lang] ?? $msg['en'];

if ($role === 'admin') {
  echo $T['welcome_admin'], "\n";
} elseif ($role === 'editor') {
  echo $T['welcome_editor'], "\n";
} else {
  echo $T['welcome_user'], "\n";
}

switch ($day) {
  case 'Sat':
  case 'Sun':
    echo $T['weekend'], "\n";
    break;
  default:
    echo $T['work'], "\n";
}

if (function_exists('match')) {
  $message = match ($code) {
    200, 201 => $T['okish'],
    400 => $T['bad'],
    401, 403 => $T['unauth'],
    404 => $T['nf'],
    default => $T['unknown'],
  };
  echo $code, ' => ', $message, "\n";
} else {
  switch ($code) {
    case 200: case 201: echo $T['okish'], "\n"; break;
    case 400: echo $T['bad'], "\n"; break;
    case 401: case 403: echo $T['unauth'], "\n"; break;
    case 404: echo $T['nf'], "\n"; break;
    default: echo $T['unknown'], "\n";
  }
}
?>