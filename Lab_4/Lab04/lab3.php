
<?php
if (!isset($_GET['submit']))  {
	echo "not authorized";
	exit;
}

$name= $_GET['name'];
$hlikia = isset($_GET['hlikia']);

$ginfo= isset($_GET['ginfo']);
$sinfo= isset($_GET['sinfo']);
$interview= isset($_GET['interview']);



$cv= $_GET['cvfile'];

$cdate= $_GET['cdate'];
$bdate= $_GET['bdate'];


echo "<b style'color: black;'>Ονοματεπώνυμο: </b> <span style='color: blue; font-weight: bold;'>" . $name . "</span><br />";


echo "<b style'color: black;'>Ηλικιακή κατηγορία: </b>";
$AgeGroup= $_GET['age'];
$agearray = array("A1" => "18-21", "A2" => "22-25", "A3" =>"26-30","A4" =>"30+");
echo "<span style='color: blue; font-weight: bold;'>" . $agearray[$AgeGroup] . "</span><br />";
echo "<br />";

echo "<b style'color: black;'>Εκπαίδευση: </b>";
$EducationGroup= $_GET['education'];
$eduarray = array("NO" => "Λύκειο", "ΒACHELOR" => "Πτυχίο", "MASTER" =>"Μεταπτυχιακό","PHD" =>"Διδακτορικό");


echo "<span style='color: blue; font-weight: bold;'>" . $eduarray[$EducationGroup] . "</span><br />";
echo "<br />";

echo "<b style'color: black;'>Αρχείο Βιογραφικού: </b> <span style='color: blue; font-weight: bold;'>" . $cv . "</span><br />";

echo "<b  style'color: black;'>Θέμα επικοινωνίας: </b><ul>";
if ($ginfo)
	echo "<li><span style='color: blue; font-weight: bold;'>Γενικές Πληροφορίες </span></li>";
if ($sinfo)
	echo "<li><span style='color: blue; font-weight: bold;'>Ειδικές Πληροφορίες</span></li>";
if ($interview)
	echo "<li><span style='color: blue; font-weight: bold;'>Συνέντευξη</span></li>";
echo "</ul>";


$message= strtoupper($_GET['message']);
echo "<b>Μήνυμα: </b> <span style='color: blue; font-weight: bold;'>" . $message . "</span><br />";
//echo strtoupper("<b>Μηνυμα: </b>" .  htmlspecialchars($_GET['message']) . "<br />"); // keimeno poy mpike sto message typwnetai kefalaia 

echo "<b style'color: black;'> Σημερινή ημερομηνία: </b> <span style='color: blue; font-weight: bold;'>" . $cdate. "</span><br />";
echo "<b style'color: black;'>Ημερομηνία γέννησης: </b> <span style='color: blue; font-weight: bold;'>" . $bdate. "</span><br />"; 

$birthDate = new DateTime($bdate); 
$currentDate = new DateTime($cdate);
 $hlikia = $currentDate->diff($birthDate)->y;

echo "<p><b style'color: black;'><span style='color:black;'>Υπολογισμένη ηλικία:</span> <span style='color:blue; font-weight:bold;'>" .$hlikia."</span></p>"; 

echo "<b style'color: black;'><p><a href='http://localhost/Lab04/Lab3.html'>Επιστροφή στην φόρμα:</a></p></b>";

?>
