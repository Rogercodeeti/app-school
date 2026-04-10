<?php

namespace App\Models;

use MF\Model\Model;

class User extends Model {

	private $id;
	private $nm_name;
    private $ds_login;
    private $ds_password;
	private $ds_email;
	
		
	public function __get($atributo) {		
		return $this->$atributo;
	}

	public function __set($atributo, $valor) {
		$this->$atributo = $valor;
	}

	//salvar
	
	public function save() {
		session_start();
		$_SESSION['msg'] = "";
				
		try{		
			$query = "INSERT INTO tb_user(nm_name,nm_login,ds_password,ds_email)VALUES( :nmname, :nmlogin,:dspassword, :dsemail)";
			
			$stmt = $this->db->prepare($query);
			
			$stmt->bindValue(':nmname', $this->__get('nm_name'));
			$stmt->bindValue(':nmlogin', $this->__get('nm_login'));
			$stmt->bindValue(':dspassword', md5($this->__get('ds_password'))); 
			$stmt->bindValue(':demail', $this->__get('ds_email'));
						
			$stmt->execute(); 
			$_SESSION['msg'] = 'Sucesso';
			echo json_encode('Sucesso ao salvar');		

			return $this;
		}
		catch (\Exception $e){

			 $_SESSION['msg'] = 'Erro';
			 echo json_encode('Erro ao salvar');	
			
		}

	}

	//Atualizar
	public function update() {
	  try{	
		session_start();
		$_SESSION['msg'] = "";

		$query = "UPDATE tb_user SET nm_user =:nmuser, 
									 nm_login =:nmlogin, 
									 ds_password =:dspassword,
		          				  	 ds_email =:dsemail, 
								 	 inadmin =:inadmin
                  WHERE id_user =:iduser ";
	
		$stmt = $this->db->prepare($query);
		$stmt->bindValue(':nmuser', $this->__get('nm_user'));
		$stmt->bindValue(':nmlogin', $this->__get('nm_login'));
		$stmt->bindValue(':dspassword', md5($this->__get('ds_password')));		
		$stmt->bindValue(':dsemail', $this->__get('ds_email'));		
		$stmt->bindValue(':inadmin', $this->__get('inadmin'));		
		$stmt->bindValue(':iduser', $this->__get('id_user'));		
		$stmt->execute();
		$_SESSION['msg'] = "<div class='alert alert-success msg' aria-label='close'>Cadastro alterado com sucesso</div>";
		return $this;
	}
	catch (\Exception $e){
		$_SESSION['msg'] = "<div class='alert alert-danger msg' role='danger' aria-label='close'>Não foi possível salvar: Duplicidade de valores: Login, password ou email já cadastrado</div>";
	}

	}

	//verifica se os campos foram preenchidos com pelos menos três dígitos ou mais
	public function validateRegistration():bool {
		$valido = true;		
	
		if(strlen($this->__get('nm_user') < 3) || strlen($this->__get('nm_login') < 3) ||
		(strlen($this->__get('ds_password')) < 3 || strlen($this->__get('ds_email')) < 3))
		{
			$valido = false;
			
		}
		return $valido;
	}

	
	public function getAllUsers() {
		$query = "
			select 
				u.id_user,
				u.nm_user, 
				u.nm_login, 
				u.ds_email,
				u.ds_password,
				u.inadmin
			from  
				tb_user u			
			";

		$stmt = $this->db->prepare($query);		
		$stmt->execute();

		return $stmt->fetchAll(\PDO::FETCH_ASSOC);
	}
	
	//Recuperação de usuários por pagina
	public function getPerPage($pLimit,$offSet) {

		$query = "
			SELECT 
				u.id_user,
				u.nm_user, 
				u.nm_login, 
				u.ds_email, 
				u.ds_password,
				u.inadmin 
			FROM 
				TB_USER u
			limit
			   $pLimit
			offset
			   $offSet 
		";		
		$stmt = $this->db->prepare($query);
		//$stmt->bindValue(':id_usuario', $this->__get('id_usuario'));
		$stmt->execute();

		return $stmt->fetchAll(\PDO::FETCH_ASSOC);
	}


	//Recuperar total de usuários por busca aproximada
	public function getTotalRecord() {

		$query = "
			SELECT 
				COUNT(*) as total				
			FROM
				tb_user ";
			 		
		$stmt = $this->db->prepare($query);		
		//$stmt->bindValue(':nm_login','%' .$this->__get('nm_login').'%');
		$stmt->execute();

		return $stmt->fetch(\PDO::FETCH_ASSOC);
	}

    //Método autenticar
	public function authenticate1() {
		        
		$query = 
		    "SELECT 
			   id,
			   nm_name,
			   ds_login,
			   ds_password,
			   ds_email
			FROM
				tb_user
		    WHERE 
			    ds_login    =:dslogin 
			AND ds_password =:dspassword";	
		
		$stmt = $this->db->prepare($query);
		$stmt->bindValue(':dslogin', $this->__get('ds_login'));
		$stmt->bindValue(':dspassword', $this->__get('ds_password'));
		
		$stmt->execute();
		//FETCH_ASSOC - Se espera um registro
		$user = $stmt->fetch(\PDO::FETCH_ASSOC);
		
		if(!empty($user['id'])  && !empty($user['ds_login'])){				
			//Se existe indice, seta o id e o nome do usuário
			$this->__set('id', $user['id']);
			$this->__set('ds_login', $user['ds_login']);
		}

		//Retorna o próprio objeto
		return $this;
		
	}

	/*Método getUser
	  Recupera o id do usuário para retornar o registro selecionado
	*/

	public function getUserSelect(){

		$query = "
		SELECT 
		  u.id_user, 		  
		  u.nm_user, 
		  u.nm_login, 
		  u.ds_email, 
		  u.ds_password,
		  u.inadmin
		FROM 
			tb_user as u				
		WHERE 
			u.id_user = :id_user													
	";			
	$stmt = $this->db->prepare($query);
	$stmt->bindValue(':id_user', $this->__get('id_user'));
	$stmt->execute();						
	return $stmt->fetch(\PDO::FETCH_ASSOC);
	}

	/*	
	Método getUserDelete
	Faz a exclusão do usuário
	*/

	//Exclusão de usuário
	public function delete(){
		$query = "DELETE from tb_user WHERE id_user = :id";
		$stmt = $this->db->prepare($query);
		$stmt->bindValue(':id',$this->__get('id_user'));
		$stmt->execute();
		$_SESSION['msg'] = "<div class='alert alert-success msg' aria-label='close'>Exclusão realizada com sucesso</div>";	
		return true;
	}

}

?>