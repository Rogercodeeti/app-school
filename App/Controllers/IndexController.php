<?php

namespace App\Controllers;

//os recursos do miniframework
use MF\Controller\Action;
use MF\Model\Container;


class IndexController extends Action {

	public function index() {
		
		$this->view->login = isset($_GET['login']) ?  $_GET['login'] : '';
		$company = Container::getModel('Company');
		$companies = $company->getAllCompany();
		$this->view->company = $companies;	
		$this->render('index');
	}
	
	public function listcourse() {
        $course = Container::getModel('Course');
		$courses= $course->getAllCourses();
		$this->view->course = $courses; 
		$this->render('courses');
	}

	
	public function edit_course(){
		$id = isset($_GET['recordId']) ? $_GET['recordId'] : '';
		$course = Container::getModel('Course');
		$course->__set('id', $id);
		$dadosCurso = $course->getCourse();

		// Retorna como JSON
		header('Content-Type: application/json');
		echo json_encode($dadosCurso);
		exit;
				
	 }

	 public function update_course() {
		
		$id = $_POST['id_course'];
		$ds_course = $_POST['ds_course'];

		$course = Container::getModel('Course');
		$course->__set('id', $id);
		$course->__set('ds_course', $ds_course);

		$resultado = $course->updateCourse();

		echo json_encode(['status' => $resultado ? 'success' : 'fail']);
	}

	public function listmodule() {
        $module = Container::getModel('Module');
		$modules= $module->getAllModules();

		$course = Container::getModel('Course');
		$courses= $course->getAllCourses();

		$this->view->module = $modules; 
		$this->view->course = $courses;
		$this->render('modules');
	}

	//Update module
	public function update_module() {
		
		$id = $_POST['edit_id_module'];
		$idcourse = $_POST['id_course'];
		$dsmodule = $_POST['ds_module'];
		$vlworkload = $_POST['vl_workload'];

		$module = Container::getModel('Module');
		$module->__set('id', $id);
		$module->__set('ds_module', $dsmodule);
		$module->__set('vl_workload', $vlworkload);
		$module->__set('id_course', $idcourse);

		$resultado = $module->updateModule();

		echo json_encode(['status' => $resultado ? 'success' : 'fail']);
	}

	public function listclassroom() {
        $classroom = Container::getModel('Classroom');
		$classrooms= $classroom->getAllClassrooms();
		
		$this->view->classroom = $classrooms; 
		$this->render('classroom');
	}

	//Update classroom
	public function update_classroom() {
		
		$id = $_POST['id'];
		$edit_ds_classroom = $_POST['ds_classroom'];
		
		$classroom = Container::getModel('Classroom');
		$classroom->__set('id', $id);
		$classroom->__set('ds_class', $edit_ds_classroom);
		
		$resultado = $classroom->updateClassroom();

		echo json_encode(['status' => $resultado ? 'success' : 'fail']);
	}

}



?>