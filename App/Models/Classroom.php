<?php

namespace App\Models;

use MF\Model\Model;

class Classroom extends Model {

	private $id;
	private $ds_class;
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
		$message = "Turma cadastrada com sucesso!";

		header("Content-Type: application/json");
				
		try{		
			$query = "INSERT INTO tb_class(ds_class,id_user,id_company)VALUES(:dsclass,:iduser,:idcompany)";
			
			$stmt = $this->db->prepare($query);
			
			$stmt->bindValue(':dsclass', $this->__get('ds_class'));
			$stmt->bindValue(':iduser', $_SESSION['id_user']);;
			$stmt->bindValue(':idcompany', $_SESSION['id_company']);				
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

	
	//Atualizar
	public function updateClassroom() {
    header("Content-Type: application/json");
    try {
        $query = "UPDATE tb_class SET ds_class = :ds_class WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ds_class', $this->__get('ds_class'));
        $stmt->bindValue(':id', $this->__get('id'));

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Turma atualizada com sucesso!'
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

	//Recuperar todas as turmas
	public function getAllClassrooms() {
		
		$query = "
			SELECT
				id,
				ds_class,
				id_user,
				DATE_FORMAT(dt_date, '%d/%m/%Y') AS dt_date
			FROM
			    tb_class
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