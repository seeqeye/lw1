<?php


require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/functions.php';

use App\Student;
use App\Group;



$student1 = new Student("Иван", "Иванов");
$student1->addGrade(4);
$student1->addGrade(5);
$student1->addGrade(4);

$student2 = new Student("Анна", "Смирнова");
$student2->addGrade(5);
$student2->addGrade(5);
$student2->addGrade(5);

$student3 = new Student("Петр", "Сидоров");
$student3->addGrade(3);
$student3->addGrade(4);
$student3->addGrade(3);

$group = new Group("ИС-21");
$group->addStudent($student1);
$group->addStudent($student2);
$group->addStudent($student3);

echo "=== Список студентов ===" . PHP_EOL;
foreach ($group->students as $student) {
    printStudentInfo($student);
}

echo PHP_EOL . "=== Информация о группе ===" . PHP_EOL;
printGroupInfo($group);

echo PHP_EOL . "=== Лучший студент ===" . PHP_EOL;
$best = $group->getBestStudent();
if ($best !== null) {
    printStudentInfo($best);
}
