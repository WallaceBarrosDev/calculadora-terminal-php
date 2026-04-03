<?php

use PHPUnit\Framework\TestCase;

require_once './src/calculadora.php';

function addStream(string $valor) {
  $stream = fopen('php://memory', 'r+');
  fwrite($stream, $valor."\n");
  rewind($stream);

  return $stream;
}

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
    $this->assertEquals(10, lerNumero(addStream("10")));
  }

  public function testeErroLerNumero() {
    $this->expectException(InvalidArgumentException::class);
    lerNumero(addStream("não é um número"));
  }

  public function testelerOperador() {
    $this->assertEquals("+", lerOperador(addStream("+")));
  }

  public function testeErroLerOperador() {
    $this->expectException(InvalidArgumentException::class);
    lerOperador(addStream("não é um operador"));
  }
}

?>
