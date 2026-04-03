<?php

include_once "calculadora.php";

printf("<== Calculadora Simples ==>\n\n");

while(true) {
  $primeiroNumero = lerNumero(STDIN);
  $operador = lerOperador(STDIN);
  $segundoNumero = lerNumero(STDIN);

  switch($operador) {
    case "+": {
      $resoltado = soma($primeiroNumero, $segundoNumero);
      printf("%d + %d = %d\n", $primeiroNumero, $segundoNumero, $resoltado);
      break;
    }
    case "-": {
      $resoltado = subtracao($primeiroNumero, $segundoNumero);
      printf("%d - %d = %d\n", $primeiroNumero, $segundoNumero, $resoltado);
      break;
    }
    case "*": {
      $resoltado = multiplicacao($primeiroNumero, $segundoNumero);
      printf("%d * %d = %d\n", $primeiroNumero, $segundoNumero, $resoltado);
      break;
    }
  }

  printf("nova operação ?\n[0] sim\n[1] não\n: ");
  if((int)trim(fgets(STDIN))) {
    break;
  }
}
