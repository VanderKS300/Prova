<?php
use PHPUnit\Framework\TestCase;

class ValidadorTest extends TestCase
{
    public function testDataColetaMinima()
    {
        $hoje = date('Y-m-d');
        $dataInvalida = date('Y-m-d', strtotime('+1 day'));
        $dataValida   = date('Y-m-d', strtotime('+3 weekdays'));

        $this->assertFalse($this->dataEhValida($dataInvalida));
        $this->assertTrue($this->dataEhValida($dataValida));
    }

    private function dataEhValida($data)
    {
        $data_sugerida = strtotime($data);
        $hoje = strtotime(date('Y-m-d'));
        return $data_sugerida >= strtotime("+2 weekdays", $hoje);
    }
}
