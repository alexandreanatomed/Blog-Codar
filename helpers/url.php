<?php
    $BASE_URL =  "https://" . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI'] . '?') . '/';
  
   /* $_SERVER['SERVER_NAME'] = Variavel superglobal que retorno o domínio;
      dirname = Retorna o diretório pai do caminho informado;
      $_SERVER['REQUEST_URI'] = Retorna a URI que o navegador está solicitando para acessar;
      '?' = Serve para separar os parametros(se houver) solicitados pelo navegador; */
      