<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Student;
use App\Group;

// 1. Создаем 3 студентов и добавляем им оценки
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

// 2. Создаем группу и добавляем студентов
$group = new Group("ИС-21");
$group->addStudent($student1);
$group->addStudent($student2);
$group->addStudent($student3);

// 3. Выводим информацию о каждом студенте
echo "=== Список студентов ===" . PHP_EOL;
foreach ($group->students as $student) {
    printStudentInfo($student);
}

// 4. Выводим информацию о группе
echo PHP_EOL . "=== Информация о группе ===" . PHP_EOL;
printGroupInfo($group);

// 5. Показываем лучшего студента
echo PHP_EOL . "=== Лучший студент ===" . PHP_EOL;
$best = $group->getBestStudent();
if ($best !== null) {
    printStudentInfo($best);
}
