
<?php

echo "-----ENTER SUBJECT GRADES-----". "\n\n";

$colite_math = readline("Mathematics: ");
$colite_science = readline("Science: ");
$colite_english = readline("English: ");
$colite_filipino = readline("Filipino: ");
$colite_pe = readline("PE: ");

echo "\n\n";

$colite_total = $colite_math + $colite_science + $colite_english + $colite_filipino + $colite_pe;
$colite_count = 5;
$colite_average = $colite_total /  $colite_count;


if ($colite_average >= 90 && $colite_average <= 100  ) {
    $colite_letterGrade = ' A';
} elseif ($colite_average >= 80 && $colite_average <= 89) {
    $colite_letterGrade = ' B';
} elseif ($colite_average >= 70 && $colite_average <= 79) {
    $colite_letterGrade = ' C';
} elseif ($colite_average >= 60 && $colite_average <= 69) {
    $colite_letterGrade = ' D';
} elseif ($colite_average >= 0 && $colite_average <= 59) {
    $colite_letterGrade = ' F';
}

$colite_remarks = ($colite_average >= 74.5) ? "PASSED" : "FAILED";

echo "Average Grade: " . $colite_average  . "\n";
echo "Remarks: " . $colite_remarks . "\n";
echo "Letter Grade:" . $colite_letterGrade . "\n";
?>