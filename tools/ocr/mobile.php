<?php
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH));
if ($path === '/home' || $path === '/') {header('Location: /student/create');exit;}
if (preg_match('~^/(assets|images|build)/[a-zA-Z0-9._/-]+\.(css|js|png|jpg|svg|woff2?|ttf|webp|ico)$~iD',$path) && !str_contains($path,'..')) return false;
if (!in_array($path,['/login','/logout','/student/create','/student/scan-id','/up'],true)) {http_response_code(404);exit;}
require getcwd().'/index.php';
