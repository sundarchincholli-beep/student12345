<?php
final class ResultService
{
    public static function percentage(array $marks): float
    {
        $earned = array_sum([
            (float) $marks['ia1_marks'],
            (float) $marks['ia2_marks'],
            (float) $marks['assignment1_marks'],
            (float) $marks['assignment2_marks'],
            (float) $marks['lab_marks'],
            (float) $marks['final_marks'],
        ]);
        return round(($earned / 200) * 100, 2);
    }

    public static function grade(float $percentage): string
    {
        return match (true) {
            $percentage >= 90 => 'O',
            $percentage >= 80 => 'A+',
            $percentage >= 70 => 'A',
            $percentage >= 60 => 'B+',
            $percentage >= 50 => 'B',
            $percentage >= 40 => 'C',
            default => 'F',
        };
    }

    public static function prediction(float $cgpa, float $attendance): string
    {
        $score = ($cgpa * 8) + ($attendance * 0.2);
        return match (true) {
            $score >= 92 => 'Likely distinction. Keep advanced practice active.',
            $score >= 75 => 'Strong pass outlook. Improve weak subject consistency.',
            $score >= 58 => 'Moderate risk. Extra mentoring recommended.',
            default => 'High risk. Immediate academic intervention required.',
        };
    }
}

