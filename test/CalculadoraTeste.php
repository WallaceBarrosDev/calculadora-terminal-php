<?php

use PHPUnit\Framework\TestCase;

require_once './src/calculadora.php';

class CalculadoraTeste extends TestCase {

  public function testeSoma() {
    $this->assertEquals(9, soma(5, 4));
  }

  public function testeSubtração() {
    $this->assertEquals(3, subtracao(7, 4));
  }

  public function testeMultiplicacao() {
    $this->assertEquals(18, multiplicacao(9, 2));
  }

  public function testeLerNumero() {
    $stream = fopen('php://memory', 'r+');
    fwrite($stream, "10\n");
    rewind($stream);

    $this->assertEquals(10, lerNumero($stream));
  }

  public function testeErroLerNumero() {
    $this->expectException(InvalidArgumentException::class);

    $stream = fopen('php://memory', 'r+');
    fwrite($stream, "Não é um númeor\n");
    rewind($stream);

    lerNumero($stream);
  }
}

?>
