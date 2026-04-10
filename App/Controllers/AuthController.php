<?php

/*
 Definição do namespace - Está no mesmo diretório
 App\Controller
*/

namespace App\Controllers;

//os recursos do miniframework
/*
 Importação dos recursos -  
 action (Abstração do controlador)
 Container - Serve para instanciar modelos
 */

use MF\Controller\Action;
use MF\Model\Container;
class AuthController extends Action{

    public function authenticate(){               
        $user = Container::getModel('User');
       
        $user->__set('ds_login',$_POST['ds_login']);
        $user->__set('ds_password',md5($_POST['ds_password']));
        $user->__set('id_company',$_POST['id_company']);


        //Antes da autenticação       
        $user->authenticate1();

        //Depois da autenticação.       
       if($user->__get('id') != '' && $user->__get('ds_login')) {				
          session_start();
                //Salva as informações nas variáveis de sessão		          
          $_SESSION['ds_login']   = $user->__get('ds_login');
          $_SESSION['id_user']    = $user->__get('id');
          $_SESSION['id_company'] = $user->__get('id_company');
                                            
          header('Location: /mainmenu'); 
           
	  } else {           
            header('Location: /?login=erro');           
		}        
    }

    public function logout() {
		session_start();
		session_destroy();
		header('Location: /');
	}
}