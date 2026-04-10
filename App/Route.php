<?php

namespace App;

use MF\Init\Bootstrap;

class Route extends Bootstrap {

	protected function initRoutes() {

		$routes['index'] = array(
			'route' => '/',
			'controller' => 'indexController',
			'action' => 'index'
		);
		
		//Rota de autenticação
		$routes['authenticate'] = array(
			'route' => '/authenticate',
			'controller' => 'AuthController',
			'action' => 'authenticate'
		);

		//Rota de menu
		$routes['mainmenu'] = array(
			'route' => '/mainmenu',
			'controller' => 'AdminController',
			'action' => 'mainmenu'
		);

		//Listagem de cursos
		$routes['listcourse'] = array(
			'route' => '/listcourse',
			'controller' => 'IndexController',
			'action' => 'listcourse'
		);
		//Cadastro de curso
		$routes['register_course'] = array(
			'route' => '/register_course',
			'controller' => 'AppController',
			'action' => 'register_course'
		);

		//edição de cursos
		$routes['edit_course'] = array(
			'route' => '/edit_course',
			'controller' => 'IndexController',
			'action' => 'edit_course'
		);

		//Alteração do curso
		$routes['update_course'] = array(
		'route' => '/update_course',
		'controller' => 'IndexController',
		'action' => 'update_course'
		);

		//Exclusão do curso
		$routes['delete_course'] = array(
		'route' => '/delete_course',
		'controller' => 'AppController',
		'action' => 'delete_course'
		);


		//listagem de disciplina
		$routes['listmodule'] = array(
		'route' => '/listmodule',
		'controller' => 'IndexController',
		'action' => 'listmodule'
		);

		//Cadastro de disciplinas
		$routes['register_module'] = array(
			'route' => '/register_module',
			'controller' => 'AppController',
			'action' => 'register_module'
		);

		//Alteração da disciplina
		$routes['update_module'] = array(
		'route' => '/update_module',
		'controller' => 'IndexController',
		'action' => 'update_module'
		);

		//Exclusão da disciplina
		$routes['delete_module'] = array(
		'route' => '/delete_module',
		'controller' => 'AppController',
		'action' => 'delete_module'
		);

		//listagem de turmas
		$routes['listclassroom'] = array(
		'route' => '/listclassroom',
		'controller' => 'IndexController',
		'action' => 'listclassroom'
		);


		//Cadastro de turmas
		$routes['register_classroom'] = array(
			'route' => '/register_classroom',
			'controller' => 'AppController',
			'action' => 'register_classroom'
		);

		//Alteração de turmas		
		$routes['update_classroom'] = array(
		'route' => '/update_classroom',
		'controller' => 'IndexController',
		'action' => 'update_classroom'
		);

		$this->setRoutes($routes);
	}

}

?>