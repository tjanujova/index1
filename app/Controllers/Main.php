<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Main extends BaseController
{

     public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)  //konstruktor = je to metor která se zpustí když vytvářím novou intanci 
     {
        parent::initController($request, $response, $logger);  // konstruktory se pojmenonávají stejně jkao třída 
     }

    public function index()
    {
       echo view("main_page");  // view šablota pro třeba nějkou stránku s pomocí modemu a contolleru
    }
     public function projekt(){
echo view("main_projekt");
     }

     public function projekt1(){
      echo view("main_projekt1");
           }

           public function projekt2(){
            echo view("main_projekt2");
                 }

                 public function projekt3(){
                  echo view("main_projekt3");
                       }




     
}
