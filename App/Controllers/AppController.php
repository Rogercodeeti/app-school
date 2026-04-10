<?php
 
namespace App\Controllers;

//os recursos do miniframework
use MF\Controller\Action;
use MF\Model\Container;

class AppController extends Action {
	
    /*
	 Função register_course
	 Objetivo: Atribuição dos valores no método set do objeto course
	*/

	public function register_course(){
	  session_start();
       try{
		
		$course = Container::getModel('Course');	
		
		$course->__set('ds_course', $_POST['ds_course']);	
		$course->__set('id_user', $_SESSION['id_user']);	
			
		$course->save();
		
	   }	
		catch (\Exception $e){
			
			echo json_encode('Erro ao salvarrrr');			   
	   }	
			
		//header('Location: /listcourse');
		exit;

	}


	/*
	 Função delete_course
	 Objetivo: Atribuição dos valores no método set do objeto course
	*/
	public function delete_course(){

		$id = $_GET['recordId'];	
		$course = Container::getModel('Course');		
		$course->__set('id',$id);
		$course->delete();
		
	}

	//register-module
	public function register_module(){
	  session_start();
       try{
		    $_SESSION['idcurso'] = $_POST['id_course'];
			$module = Container::getModel('Module');	
			$module->__set('id_course', $_POST['id_course']);
			$module->__set('ds_module', $_POST['ds_module']);	
			$module->__set('vl_workload', $_POST['nr_carga_horaria']);
			$module->__set('id_user', $_SESSION['id_user']);
				
			$module->save();
		
	   }	
		catch (\Exception $e){
			
			echo json_encode('Erro ao salvar'.$e->getmessage());			   
	   }	
			
		//header('Location: /listcourse');
		exit;

	}

	/*
	 Função delete_module
	 Objetivo: Atribuição dos valores no método set do objeto course
	*/
	public function delete_module(){

		$id = $_GET['recordId'];	
		$module = Container::getModel('Module');		
		$module->__set('id',$id);
		$module->delete();
		
	}

	/*
	 Função register_classroom
	 Objetivo: Atribuição dos valores no método set do objeto classroom
	*/
	public function register_classroom(){
	  session_start();
       try{
		
		$classroom = Container::getModel('Classroom');	
		
		$classroom->__set('ds_class', $_POST['ds_class']);	
		$classroom->__set('id_user', $_SESSION['id_user']);	
		$classroom->__set('id_company', $_SESSION['id_company']);	
			
		$classroom->save();
		
	   }	
		catch (\Exception $e){
			
			echo json_encode('Erro ao salvar');			   
	   }	
		
		exit;

	}
	
	
}
?>