<?php

	require_once '../../config/conex.php';
	// require_once 'logs.php';

	class usuariosModel extends Conexion{

		private $id;
		private $cedula;
		private $nombre;
		private $apellido;
		private $password;
		private $estatus;

		public function setId($id){ $this->id = $id; }
		public function getId(){ return $this->id; }
		public function setCedula($cedula){ $this->cedula = $cedula; }
		public function getCedula(){ return $this->cedula; }
		public function setNombre($nombre){ $this->nombre = $nombre; }
		public function getNombre(){ return $this->nombre; }
		public function setApellido($apellido){ $this->apellido = $apellido; }
		public function getApellido(){ return $this->apellido; }
		public function setPassword($password){ $this->password = $password; }
		public function getPassword(){ return $this->password; }
		public function setEstatus($estatus){ $this->estatus = $estatus; }
		public function getEstatus(){ return $this->estatus; }

		public function listar(){

			try {

				$sql = ("SELECT * FROM usuarios");

				$stmt = parent::conectar()->prepare($sql);

				$x = $stmt->execute();

				$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

				$result = array('success' => true, 'datos' => $data );

			} catch ( Exception $e ) {

				// var_dump($e->getMessage());
				// exit();
				$result = array('success' => false, 'error' => 1 );
			}

			return $result;

			$conex = null;

		} #Fin Funcion

		public function consultar(){

			try {

				$sql = ("SELECT * FROM usuarios WHERE id = :id");

				$stmt = parent::conectar()->prepare($sql);
				$stmt->bindparam(":id", $this->id, PDO::PARAM_STR);

				$x = $stmt->execute();

				$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

				$result = array('success' => true, 'datos' => $data );

			} catch ( Exception $e ) {

				// var_dump($e->getMessage());
				// exit();
				$result = array('success' => false, 'error' => 1 );
			}

			return $result;

			$conex = null;

		} #Fin Funcion

		public function crear(){

			try {

				$sql = ("INSERT INTO usuarios (cedula, nombre, apellido, password, estatus) VALUES (:cedula, :nombre, :apellido, :password, 1)");

				$stmt = parent::conectar()->prepare($sql);
				$stmt->bindparam(":cedula", $this->cedula, PDO::PARAM_STR);
				$stmt->bindparam(":nombre", $this->nombre, PDO::PARAM_STR);
				$stmt->bindparam(":apellido", $this->apellido, PDO::PARAM_STR);
				$stmt->bindparam(":password", $this->cedula, PDO::PARAM_STR);

				$x = $stmt->execute();

				$result = array('success' => true);

			} catch ( Exception $e ) {

				var_dump($e->getMessage());
				exit();
				$result = array('success' => false, 'error' => 1 );
			}

			return $result;

			$conex = null;

		} #Fin Funcion

		public function editar(){

			try {

				$sql = ("UPDATE usuarios SET cedula=:cedula, nombre=:nombre, apellido = :apellido, password = :password, estatus = :estatus WHERE id = :id");

				$stmt = parent::conectar()->prepare($sql);
				$stmt->bindparam(":cedula", $this->cedula, PDO::PARAM_STR);
				$stmt->bindparam(":nombre", $this->nombre, PDO::PARAM_STR);
				$stmt->bindparam(":apellido", $this->apellido, PDO::PARAM_STR);
				$stmt->bindparam(":password", $this->password, PDO::PARAM_STR);
				$stmt->bindparam(":estatus", $this->estatus, PDO::PARAM_STR);
				$stmt->bindparam(":id", $this->id, PDO::PARAM_STR);

				$x = $stmt->execute();

				$result = array('success' => true);

			} catch ( Exception $e ) {

				// var_dump($e->getMessage());
				// exit();
				$result = array('success' => false, 'error' => 1 );
			}

			return $result;

			$conex = null;

		} #Fin Funcion

		public function eliminar(){

			try {

				$sql = ("DELETE FROM usuarios WHERE id = :id");

				$stmt = parent::conectar()->prepare($sql);
				$stmt->bindparam(":id", $this->id, PDO::PARAM_INT);

				$x = $stmt->execute();

				$result = array('success' => true);

			} catch ( Exception $e ) {

				// var_dump($e->getMessage());
				// exit();
				$result = array('success' => false, 'error' => 1 );
			}

			return $result;

			$conex = null;

		} #Fin Funcion
	} #Fin clase
?>