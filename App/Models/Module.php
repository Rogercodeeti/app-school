<?php

namespace App\Models;

use MF\Model\Model;

class Module extends Model {

	private $id;
	private $ds_module;
    private $vl_workload;
    private $id_course;
	private $id_user;
	private $dt_date;

		
	public function __get($atributo) {		
		return $this->$atributo;
	}

	public function __set($atributo, $valor) {
		$this->$atributo = $valor;
	}

	//salvar	
	public function save() {
		// Aqui você conecta no banco, faz os INSERTs, etc.
		$success = true;
		$message = "Disciplina cadastrada com sucesso!";

		header("Content-Type: application/json");
				
		try{		
			$query = "INSERT INTO tb_module(ds_module,vl_workload,id_course,id_user)VALUES(:dsmodule,:vlworkload,:idcourse,:iduser)";
			
			$stmt = $this->db->prepare($query);
			
			$stmt->bindValue(':dsmodule', $this->__get('ds_module'));
			$stmt->bindValue(':vlworkload', $this->__get('vl_workload'));
			$stmt->bindValue(':idcourse', $this->__get('id_course'));
			$stmt->bindValue(':iduser', $this->__get('id_user'));
						
			$stmt->execute(); 
							
			echo json_encode([
				'success' => $success,
				'message' => $message
       		 ]);
							
			return $this;
		}
		catch (\Exception $e){
			
			 echo json_encode('Erro ao salvar '.$e->getmessage());	
		}

	}

	//Recuperar todos os cursos
	public function getCourse(){

		 $query = "SELECT id, ds_course, id_user, dt_date FROM tb_course WHERE id = :id";
		 $stmt = $this->db->prepare($query);
		 $stmt->bindValue(':id', $this->__get('id'));
		 $stmt->execute();
		 $course = $stmt->fetch(\PDO::FETCH_ASSOC);
		
		 return $course;
	}	


	//Atualizar
	public function updateModule() {
    header("Content-Type: application/json");
    try {
        $query = "UPDATE tb_module SET ds_module = :ds_module, vl_workload = :vl_workload, id_course =:id_course WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ds_module', $this->__get('ds_module'));
		$stmt->bindValue(':vl_workload', $this->__get('vl_workload'));
		$stmt->bindValue(':id_course', $this->__get('id_course'));
        $stmt->bindValue(':id', $this->__get('id'));

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Disciplina atualizada com sucesso!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao atualizar no banco de dados.'
            ]);
        }
    } catch (\Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Erro interno: ' . $e->getMessage()
        ]);
    }

    exit;
}

	//Recuperar todas as disciplinas
	public function getAllModules() {
		
		$query = "
			SELECT
				m.id,
				c.ds_course,
				m.id_course,
				m.ds_module,
				m.vl_workload,
				m.id_user,
				m.dt_date
			FROM
				tb_module m
			INNER JOIN tb_course c on
				(m.id_course = c.id)
			";

		$stmt = $this->db->prepare($query);		
		$stmt->execute();

		return $stmt->fetchAll(\PDO::FETCH_ASSOC);
	}
	
	/*	
	Método delete
	Faz a exclusão do Módulo
	*/
	
	public function delete(){
		// header("Content-Type: application/json");
		// $query = "DELETE FROM tb_module WHERE id = :id";
		// $stmt = $this->db->prepare($query);
		// $stmt->bindValue(':id',$this->__get('id'));
		// if ($stmt->execute()) {
        //     echo json_encode([
        //         'success' => true,
        //         'message' => 'Disciplina excluída com sucesso!'
        //     ]);
		// }
		
		// return true;
	}

    
}

?>