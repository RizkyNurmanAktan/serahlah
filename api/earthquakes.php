<?php
header('Content-Type: application/json; charset=utf-8');
require_once(__DIR__ . '/../config.php');

$sql = "SELECT * FROM earthquakes ORDER BY time_wib DESC LIMIT 100";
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
            'magnitude' => (float)$r['magnitude'],
            'depth_km' => (int)$r['depth_km'],
            'time_wib' => $r['time_wib'],
            'place' => $r['place']
        ]
    ];
}
echo json_encode(['type'=>'FeatureCollection','features'=>$features], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
