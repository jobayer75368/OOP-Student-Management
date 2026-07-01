<?php

namespace App;

class Student
{
    public string $name;
    public int $roll;
    public int $mark;

    public static array $allStudents = [];

    public function add(string $name, int $roll, int $mark)
    {
        $this->name = $name;
        $this->roll = $roll;
        $this->mark = $mark;

        self::$allStudents[] = $this;
    }
    public static function totalMarks()
    {
        $total = 0;

        foreach (self::$allStudents as $student) {
            $total += $student->mark;
        }
        return $total;
    }
    public static function averageMark()
    {
        $count = count(self::$allStudents);

        return self::totalmarks() / $count;
    }
    public static function highest()
    {
        $mark = array_column(self::$allStudents, 'mark');
        return max($mark);
    }
}
