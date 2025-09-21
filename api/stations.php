<?php
header('Content-Type: application/json; charset=utf-8');
require_once(__DIR__ . '/../config.php');

$sql = "SELECT * FROM stations";
$res = $conn->query($sql);
$features = [];
while ($r = $res->fetch_assoc()) {
    $features[] = [
        'type' => 'Feature',
        'geometry' => [
            'type' => 'Point',
            'coordinates' => [(float)$r['longitude'], (float)$r['latitude']]
        ],
        'properties' => [
            'id' => (int)$r['id'],
            'name' => $r['name'],
            'code' => $r['code'],
            'type' => $r['type'],
            'province' => $r['province']
        ]
    ];
}
echo json_encode(['type'=>'FeatureCollection','features'=>$features], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
