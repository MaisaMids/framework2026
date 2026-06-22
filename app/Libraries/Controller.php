<?php
class Controller{
    public function model($model){
        require_once '../app/Models/'.$model.'.php';
        return new $model;
    }//fim da função model
    public funcion view($view, $dados = []){
        $arquivo = ('../app/View/'.$view.'.php');
        if(file_exists($arquivo)){
            require_onde $arquivo;
        }else{
            die("O arquivo não existe");
    }//fim do if else
    }//fim da função
}//fim da classe Controller