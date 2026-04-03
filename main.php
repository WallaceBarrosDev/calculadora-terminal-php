<?php

include_once "calculadora.php";

while(true) {
  try {
    printf("%d\n", lerNumero(STDIN));
    break;
  } catch (InvalidArgumentException $err) {
    printf("Erro: %s\n", $err->getMessage());
  }
}
