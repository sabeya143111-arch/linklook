<?php
declare(strict_types=1);
require_once __DIR__ . '/storage.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') linklook_json(['status'=>'error','message'=>'POST required'],405);
if (($_POST['consent'] ?? '') !== '1') linklook_json(['status'=>'error','message'=>'Explicit snapshot upload consent is required'],403);
$image = (string)($_POST['image'] ?? '');
if (!preg_match('#^data:image/(jpeg|png);base64,#', $image, $m)) linklook_json(['status'=>'error','message'=>'A JPEG or PNG snapshot is required'],422);
$encoded = substr($image, strpos($image, ',') + 1);
$binary = base64_decode($encoded, true);
if ($binary === false || strlen($binary) < 100 || strlen($binary) > 5*1024*1024) linklook_json(['status'=>'error','message'=>'Image is invalid or exceeds 5 MB'],422);
$info = @getimagesizefromstring($binary);
if (!$info || !in_array($info['mime'] ?? '', ['image/jpeg','image/png'], true)) linklook_json(['status'=>'error','message'=>'Uploaded content is not a valid image'],422);
try {
    $dir = linklook_data_dir().'/uploads';
    if (!is_dir($dir) && !mkdir($dir,0775,true) && !is_dir($dir)) throw new RuntimeException('Upload directory unavailable');
    $name = 'snapshot_'.gmdate('Ymd_His').'_'.bin2hex(random_bytes(4)).'.'.($m[1]==='jpeg'?'jpg':'png');
    if (file_put_contents($dir.'/'.$name,$binary,LOCK_EX) === false) throw new RuntimeException('Write failed');
    file_put_contents(linklook_data_dir().'/uploads.jsonl',json_encode(['time'=>gmdate('c'),'file'=>$name,'bytes'=>strlen($binary)],JSON_UNESCAPED_SLASHES)."\n",FILE_APPEND|LOCK_EX);
    linklook_json(['status'=>'success','message'=>'Snapshot uploaded: '.$name]);
} catch (Throwable $e) { error_log('LinkLook snapshot save failed: '.$e->getMessage()); linklook_json(['status'=>'error','message'=>'Could not save snapshot'],500); }
