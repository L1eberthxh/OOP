<?php

class Student
{
    
    private string $name;
    private array $grades = []; 

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function addGrade(int $grade): void
    {
        if ($grade >= 1 && $grade <= 10) {
            $this->grades[] = $grade;
        }
    }

    
    public function getAverage(): float
    {
        if (empty($this->grades)) {
            return 0.0;
        }

        $sum = array_sum($this->grades);
        $count = count($this->grades);

      
        
        return round($sum / $count, 2);
    }

    
    public function getInfo(): string
    {
        $avg = $this->getAverage();
        $gradesList = implode(', ', $this->grades);

        return "Студент: {$this->name}, оценки: [{$gradesList}], средний балл: {$avg}";
    }
}


$student = new Student("Костя");
$student->addGrade(5);
$student->addGrade(4);
$student->addGrade(5);
$student->addGrade(5);

echo $student->getAverage(); 


echo "\n" . $student->getInfo();


?>