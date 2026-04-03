<?php

function soma(int $n1, int $n2): int {
  return $n1 + $n2;
}

function subtracao(int $n1, int $n2): int {
  return $n1 - $n2;
}

function multiplicacao(int $n1, int $n2): int {
  return $n1 * $n2;
}

function lerNumero($stream): string {
  printf("Digite um número: ");
  $resultado = trim(fgets($stream));

  if(!is_numeric($resultado)) {
    throw new InvalidArgumentException("Caracter ivalido");
  }

  return (int) $resultado;
}

?>
