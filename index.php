<?php

use App\Student;

require "vendor/autoload.php";

$student1 = new Student;
$student1->add("Jobayer", 13, 85);

$student2 = new Student;
$student2->add("Rahim", 14, 83);

$student3 = new Student;
$student3->add("Kazi", 15, 91);

$student4 = new Student;
$student4->add("Arafat", 16, 75);

$student5 = new Student;
$student5->add("Sojib", 17, 71);

$student6 = new Student;
$student6->add("Ahamad", 18, 88);


foreach (Student::$allStudents as $student) {
    echo "$student->name - Roll: $student->roll - Mark: $student->mark\n";
}
echo "Total Mark: " . Student::totalMarks() . "\n";
echo "Average Mark :" . Student::averageMark() . "\n";
echo "Highest Mark :" . Student::highest();
