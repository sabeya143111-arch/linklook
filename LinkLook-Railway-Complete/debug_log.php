<?php
declare(strict_types=1);
require_once __DIR__ . '/storage.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') linklook_json(['status'=>'error','message'=>'POST required'],405);
$message = trim((string)($_POST['message'] ?? ''));
if ($message === '' || strlen($message) > 1000) linklook_json(['status'=>'error','message'=>'A short message is required'],422);
try { file_put_contents(linklook_data_dir().'/debug.log','['.gmdate('c').'] '.str_replace(["\r","\n"],' ',$message)."\n",FILE_APPEND|LOCK_EX); linklook_json(['status'=>'success']); }
catch (Throwable $e) { linklook_json(['status'=>'error','message'=>'Could not write log'],500); }
