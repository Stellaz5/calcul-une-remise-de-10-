<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

final class TestRemise extends TestCase
{
    public function testCalculEtProprieteRemise(): void
    {
        $remise = new Remise();

        $this->assertEqualsWithDelta(10.0, $remise->calcul(100.0), 0.0001);
        $this->assertEqualsWithDelta(0.0, $remise->calcul(0.0), 0.0001);
        $this->assertEqualsWithDelta(2.5, $remise->calcul(25.0), 0.0001);
        $this->assertEqualsWithDelta(2.5, $remise->remise, 0.0001);
    }
}
