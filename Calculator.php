
<?php

function calculateBonus($salary)
{
    //var_dump(is_numeric("hello"));
    if (!is_numeric($salary)) {
    throw new InvalidArgumentException("Salary must be a number");
    }
    if ($salary < 0) {
        throw new InvalidArgumentException("Salary cannot be negative");
    }

    return $salary * 0.10;
}