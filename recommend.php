<?php
$conn = mysqli_connect("localhost","root","","location_dss");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$business = $_POST['business'];
$budget = intval($_POST['budget']);

$query = "SELECT * FROM locations";
$result = mysqli_query($conn,$query);

if(!$result){
    die("Query failed: " . mysqli_error($conn));
}

$locations_scores = array();

while($row = mysqli_fetch_assoc($result)){

    if($budget >= $row['rent']){
        $affordability = ($budget - $row['rent']) / $budget;
    } else {
        $affordability = 0;
    }

    $score =
    ($row['population'] * 0.3) +
    ((10 - $row['competition']) * 0.2) +
    ($row['accessibility'] * 0.2) +
    ($row['security_level'] * 0.2) +
    ($affordability * 1000 * 0.1);

    $locations_scores[] = array(
        'location' => $row['location_name'],
        'score' => $score
    );
}

usort($locations_scores, function($a, $b) {
    return $b['score'] <=> $a['score'];
});

$top3 = array_slice($locations_scores, 0, 3);

echo "<h2>Top 3 Recommended Locations for your business</h2>";
echo "<p>Business Type: $business | Budget: Ksh $budget</p>";
echo "<ol>";
foreach($top3 as $loc){
    echo "<li>".$loc['location']." - Score: ".round($loc['score'],2)."</li>";
}
echo "</ol>";
?>