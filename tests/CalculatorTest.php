
<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Calculator.php';

class CalculatorTest extends TestCase
{
    public function testCalculateBonusFor50000()
    {
        $this->assertEquals(9999, calculateBonus(50000));
    }

    public function testCalculateBonusFor60000()
    {
        $this->assertEquals(6000, calculateBonus(60000));
    }

    public function testCalculateBonusFor80000()
    {
        $this->assertEquals(8000, calculateBonus(80000));
    }
    public function testNegativeSalaryThrowsException()
    {
        $this->expectException(InvalidArgumentException::class);

        calculateBonus(-5000);
    }
    public function testNonNumericSalaryThrowsException()
    {
        $this->expectException(InvalidArgumentException::class);

        calculateBonus("hello");
    }
}
