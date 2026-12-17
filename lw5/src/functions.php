<?php

use App\Student;
use App\Group;

function printStudentInfo(Student $student): void
{
    echo "Студент: {$student->firstName} {$student->lastName} | Средний балл: {$student->getAverage()}" . PHP_EOL;
}

function printGroupInfo(Group $group): void
{
    $count = count($group->students);
    echo "Группа: {$group->groupName} | Студентов: {$count} | Средний балл группы: {$group->getGroupAverage()}" . PHP_EOL;
}
