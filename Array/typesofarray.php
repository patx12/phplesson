<?php
$fruits = array("Apple", "Banana", "Mango");

echo $fruits[0] . "<br>";
echo $fruits[1] . "<br>";
$students = array(
    "name" => "Angelo",
    "age" => 20,
    "course" => "IT"
);

//Associative Array.
echo "Name: " . $students["name"] . "<br>";
echo "Age: " . $students["age"] . "<br>";
echo "Course: " . $students["course"] . "<br>";
$students = array(
    array("name" => "Angelo", "age" => 20, "course" => "IT"),
    array("name" => "Jeany ", "age" => 22, "course" => "CS"),
    array("name" => "Juan", "age" => 21, "course" => "Math"),
);

//Multidimensional Arra.
echo $students[0]["name"] . "<br>";
echo $students[1]["age"] . "<br>";
echo $students[2]["course"] . "<br>";

$text = "apple,banana,orange";
$fruits = explode(",", $text);
print_r($fruits);
echo "<br><br>";

$fruits2 = array("apple", "banana", "orange");
$text2 = implode(" - ", $fruits2);
echo $text2;
?>