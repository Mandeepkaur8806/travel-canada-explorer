<?php
require 'Database/database.php';
$pdo = db_connect();

$sql = "INSERT INTO provinces(name_en, name_fr, image)
        VALUES(:name_en, :name_fr, :image)";
$stmt = $pdo->prepare($sql);

$data = [
    ['Alberta', 'Alberta', 'alberta.jpg'],
    ['Brirish Columbia', 'Columbie-Britannique', 'bc.jpg'],
    ['Manitoba', 'Manitoba', 'manitoba.jpg'],
    ['New Brunswick', 'Nouveau-Brunswick', 'new_brunswick.jpg'],
    ['Newfoundland and Labrador', 'Terre-Neuve-et-Labrador', 'newfoundland.jpg'],
    ['Nova Scotia', 'Nouvelle-Ècosse', 'nova_scotia.jpg'],
    ['Ontario', 'Ontario', 'ontario.jpg'],
    ['Prince Edward Island', 'Ile-du-Prince-Èdouard', 'prince_edward.jpg'],
    ['Quebec', 'Québec', 'quebec.jpg'],
    ['Saskatchewan', 'SAskatchewan', 'saskatchewan.jpg']
];
foreach($data as $row){
    $stmt-> execute([
        ':name_en' => $row[0],
        ':name_fr' => $row[1],
        ':image'   => $row[2]
        ]);
}
echo "Provinces inserted successfully!";