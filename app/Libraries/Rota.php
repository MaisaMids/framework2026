<?php
// Arquivo: Rota.php
     class Rota {// Definindo a classe Rota
     private $controlador = "Paginas";
     public function __construct() {// Construtor da classe Rota
     $url = $this->url() ? $this->url() : [0]; // Chamando o método url dentro do construtor para testar a funcionalidade
     if(file_exists('../app/Controllers/'.ucwords($url[0]).'.php')){
          $this->controlador = ucwords($url[0]);
          unset($url[0]);
     }
     require_once '../app/Controllers/'.$this->controlador.'.php';// Incluindo o arquivo do controlador
     $this->controlador = new $this->controlador;// Criando uma instância do controlador
     var_dump($this); 
}
     private function url() {// Método para obter a URL atual
     $url = filter_input(INPUT_GET, 'url', FILTER_SANITIZE_URL);// o filter sanitize_url remove todos os caracteres ilegais de uma URL.
     if(isset($url)){
     //trim - Retira o espaço no inicio e no final de uma string
     //rtrim - Retira o espaço em branco ou outros caracteres do final de uma string
     $url = trim(rtrim($url, '/')); 
     $url = explode('/', $url);// Divide a URL em partes usando o caractere '/' como delimitador 
     return $url;//retorna a url
     }// fim dao if
   }//fim da função url
}// fim da classe Rota
?>