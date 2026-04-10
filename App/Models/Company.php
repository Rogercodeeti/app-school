<?php

namespace App\Models;

use MF\Model\Model;

class Company extends Model {

	private $id_company;	
	private $nm_socialreazon;
    private $nm_fantasyname;
    private $nr_cnpj;
	private $nr_zipcode;
	private $ds_address;
	private $ds_neighbordhood;			
	private $ds_city;
	private $ds_state;
	private $ds_email;
	private $nr_phone;
		
	public function __get($atributo) {		
		return $this->$atributo;
	}

	public function __set($atributo, $valor) {
		$this->$atributo = $valor;
	}

	public function save() {
		//session_start();	
			
		
		try{		
			$query = "INSERT INTO tb_company(nm_socialreazon,nm_fantasyname,nr_cnpj,nr_zipcode,ds_address,ds_neighbordhood,ds_city,ds_state,ds_email,nr_phone)VALUES(:nmsocialreazon,:nmfantasyname, :nrcnpj,:nrzipcode,:dsaddress,:dsneighbordhood,:dscity,:dsstate,:dsemail,:nrphone)";

			$stmt = $this->db->prepare($query);			
			$stmt->bindValue(':nmsocialreazon', $this->__get('nm_socialreazon'));
			$stmt->bindValue(':nmfantasyname', $this->__get('nm_fantasyname')); 
			$stmt->bindValue(':nrcnpj', $this->__get('nr_cnpj'));
			$stmt->bindValue(':nrzipcode', $this->__get('nr_zipcode'));
			$stmt->bindValue(':dsaddress', $this->__get('ds_address'));
			$stmt->bindValue(':dsneighbordhood', $this->__get('ds_neighbordhood'));
			$stmt->bindValue(':dscity', $this->__get('ds_city'));
			$stmt->bindValue(':dsstate', $this->__get('ds_state'));
			$stmt->bindValue(':dsemail', $this->__get('ds_email'));
			$stmt->bindValue(':nrphone', $this->__get('nr_phone'));
			
			
			$stmt->execute(); 
			echo json_encode('Sucesso ao salvar');				
			return $this;
		}
		catch (\Exception $e){
			 $_SESSION['ERRO'] = 'Erro ao salvar '.$e->getMessage();

			 echo json_encode('Erro ao salvar');	
			
		}

	}


	//Update na tabela tb_company

	public function update() {

		try{

		  $query = "UPDATE tb_company SET  id_company   =:idcompany,
		  							   nm_socialreazon  =:nmsocialreazon,	 
									   nm_fantasyname   =:nmfantasyname,
									   nr_cnpj          =:nrcnpj, 
									   nr_zipcode       =:nrzipcode,
									   ds_address       =:dsaddress,
									   ds_neighbordhood  =:dsneighbordhood,
									   ds_city          =:dscity,
									   ds_state         =:dsstate,
									   ds_email			=:dsemail,
									   nr_phone         =:nrphone
									  
						WHERE id_company   =:idcompany";								  
	  
		  $stmt = $this->db->prepare($query);
		  $stmt->bindValue(':idcompany', $this->__get('id_company'));
		  $stmt->bindValue(':nmsocialreazon', $this->__get('nm_socialreazon'));	
		  $stmt->bindValue(':nmfantasyname', $this->__get('nm_fantasyname'));	
		  $stmt->bindValue(':nrcnpj', $this->__get('nr_cnpj'));
		  $stmt->bindValue(':nrzipcode', $this->__get('nr_zipcode'));		
		  $stmt->bindValue(':dsaddress', $this->__get('ds_address'));		
		  $stmt->bindValue(':dsneighbordhood', $this->__get('ds_neighbordhood'));		
		  $stmt->bindValue(':dscity', $this->__get('ds_city'));		
		  $stmt->bindValue(':dsstate', $this->__get('ds_state'));		
		  $stmt->bindValue(':dsemail', $this->__get('ds_email'));		
		  $stmt->bindValue(':nrphone', $this->__get('nr_phone'));	
		  $stmt->bindValue(':dsaddress', $this->__get('ds_address'));
		  $stmt->execute();		

		  return $this;
	  }
	  catch (\Exception $e){		    
		 $_SESSION['msg'] = "Exc na alteração ".$e->getMessage();	
	  }
  
	  }

	//Fim de registros da tabekla tb_company


	/*Recupera os registros da tabela empresa */

	public function getAllCompany() {
		$query = "
			SELECT 
				c.id_company,
				c.nm_socialreazon,
				c.nm_fantasyname 				
			FROM  
				tb_company c";
										
		$stmt = $this->db->prepare($query);				
		$stmt->execute();
		return $stmt->fetchAll(\PDO::FETCH_ASSOC);
	}
	/*Fim do recupera registros da tabela empresa*/

	//Recupera o registro de uma empresa selecionada
	public function getCompany() {
		$query = "
			SELECT 
			    *			
			FROM  
				tb_company c
			WHERE
				c.id_company =:idCompany";									
		$stmt = $this->db->prepare($query);		
		$stmt->bindValue(':idCompany', $this->__get('id_company'));		
		$stmt->execute();

		return $stmt->fetch(\PDO::FETCH_ASSOC);
	}
	//Fim do recupera registro de uma empresa selecionada
	
    
}

?>