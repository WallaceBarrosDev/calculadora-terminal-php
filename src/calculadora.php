<?php

/**
 * Realiza a soma de dois números inteiros.
 *
 * @param int $n1 Primeiro número.
 * @param int $n2 Segundo número.
 * @return int O resultado da soma.
 */
function soma(int $n1, int $n2): int {
  return $n1 + $n2;
}

/**
 * Realiza a subtração entre dois números inteiros.
 *
 * @param int $n1 Minuendo.
 * @param int $n2 Subtraendo.
 * @return int O resultado da diferença.
 */
function subtracao(int $n1, int $n2): int {
  return $n1 - $n2;
}

/**
 * Realiza a multiplicação de dois números inteiros.
 *
 * @param int $n1 Primeiro fator.
 * @param int $n2 Segundo fator.
 * @return int O produto da multiplicação.
 */
function multiplicacao(int $n1, int $n2): int {
  return $n1 * $n2;
}

/**
 * Lê uma entrada do stream e valida se é um valor numérico.
 *
 * @param resource $stream O recurso de entrada (ex: STDIN ou arquivo).
 * @throws InvalidArgumentException Caso a entrada contenha caracteres não numéricos.
 * @return int O número lido convertido para inteiro.
 */
function lerNumero($stream): int {
  printf("Digite um número: ");
  $resultado = trim(fgets($stream));

  if(!is_numeric($resultado)) {
    throw new InvalidArgumentException("Caracter invalido");
  }

  return (int) $resultado;
}

/**
 * Lê uma entrada do stream e valida se é um operador definido.
 *
 * @param resource $stream O resource de entrada (ex: STDIN ou arquivo).
 * @throws InvalidArgumentException Caso a entada não seja um operador definido.
 * @return string O operador lido na stream.
 */
function lerOperador($stream): string {
  $operadores = ["+", "-", "*"];

  printf("Digite uma operação: < +, -, * >\n: ");
  $resultado = trim(fgets($stream));

  if(!in_array($resultado, $operadores)) {
    throw new InvalidArgumentException("Operador invalido");
  };

  return $resultado;
}

?>
