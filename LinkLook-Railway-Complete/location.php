<?php
declare(strict_types=1);
require_once __DIR__ . '/storage.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') linklook_json(['status'=>'error','message'=>'POST required'],405);
if (($_POST['consent'] ?? '') !== '1') linklook_json(['status'=>'error','message'=>'Explicit location consent is required'],403);
$lat = filter_var($_POST['lat'] ?? null, FILTER_VALIDATE_FLOAT);
$lon = filter_var($_POST['lon'] ?? null, FILTER_VALIDATE_FLOAT);
$acc = filter_var($_POST['acc'] ?? null, FILTER_VALIDATE_FLOAT);
if ($lat === false || $lon === false || $acc === false || $lat < -90 || $lat > 90 || $lon < -180 || $lon > 180 || $acc < 0) {
    linklook_json(['status'=>'error','message'=>'Valid latitude, longitude and accuracy are required'],422);
}
try {
    $record = ['time'=>gmdate('c'),'latitude'=>$lat,'longitude'=>$lon,'accuracy_m'=>$acc];
    $dir = linklook_data_dir();
    file_put_contents($dir.'/locations.jsonl', json_encode($record,JSON_UNESCAPED_SLASHES)."\n", FILE_APPEND|LOCK_EX);
    $text = "Date: {$record['time']}\nLatitude: {$lat}\nLongitude: {$lon}\nAccuracy: {$acc} meters\nGoogle Maps: https://www.google.com/maps?q={$lat},{$lon}\n\n";
    file_put_contents($dir.'/saved.locations.txt',$text,FILE_APPEND|LOCK_EX);
    linklook_json(['status'=>'success','message'=>'Location shared successfully.']);
} catch (Throwable $e) { error_log('LinkLook location save failed: '.$e->getMessage()); linklook_json(['status'=>'error','message'=>'Could not save location'],500); }
