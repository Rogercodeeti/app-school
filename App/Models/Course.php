<?php

namespace App\Models;

use MF\Model\Model;

class Course extends Model {

	private $id;
	private $ds_course;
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
		$message = "Curso cadastrado com sucesso!";

		header("Content-Type: application/json");
		
		$_SESSION['msg'] = "";
		$description = $this->__get('ds_course');
		$id_user     = $this->__get('id_user');
		try{		
			$query = "INSERT INTO tb_course(ds_course,id_user)VALUES(:dscourse,:iduser)";
			
			$stmt = $this->db->prepare($query);
			
			$stmt->bindValue(':dscourse', $this->__get('ds_course'));
			$stmt->bindValue(':iduser', $this->__get('id_user'));
						
			$stmt->execute(); 
							
			echo json_encode([
				'success' => $success,
				'message' => $message
       		 ]);
							
			return $this;
		}
		catch (\Exception $e){
			
			 echo json_encode('Erro ao salvar ');	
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
	public function updateCourse() {
    header("Content-Type: application/json");

    try {
        $query = "UPDATE tb_course SET ds_course = :ds_course WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ds_course', $this->__get('ds_course'));
        $stmt->bindValue(':id', $this->__get('id'));

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Curso atualizado com sucesso!'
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


	//Recuperar todos os cursos
	public function getAllCourses() {
		
		$query = "
			SELECT 
				c.id,
				c.ds_course, 
				c.id_user, 
				DATE_FORMAT(c.dt_date, '%d/%m/%Y') AS dt_date
			FROM  
				tb_course c			
					
			";

		$stmt = $this->db->prepare($query);		
		$stmt->execute();

		return $stmt->fetchAll(\PDO::FETCH_ASSOC);
	}
	
	
	/*	
	Método delete
	Faz a exclusão do curso
	*/
	
	public function delete(){
		header("Content-Type: application/json");
		
		 return $this->deleteRecord(
        'tb_course',     // tabela
        'id',            // chave primária
        $this->__get('id'),
        'Não é possível excluir este curso. Existem disciplinas vinculadas a ele.'
    );


	}

}

?>