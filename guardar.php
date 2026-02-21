<?php
 
$conectar=@mysql_connect('localhost','ByFrozt','')

if(!$conectar){
	echo"no se pudo conectar con el servidor";
}
else{$base=mysql_select_db('prueba');
if(*$base){
	echo"no se encontro la base de datos";
  }
}
 
$Nombre=$_POST['Nombre Completo'];
$Correo=$_POST['Correo electronico
'];
$Numero=$_POST['Numero de Telefono'];
$Direccion=$_POST['Direccion'];

$sql="INSERT INTO datos VALUES('$Nombre',
                               '$Correo',
                               '$Numero',
                               '$Direccion');
$ejecutar=mysql_query($sql);

if(!$ejecutar){
	echo"hubo un error ";
}else{
	echo"Datos Guardados Correctamente a href='index.html'>Volver</a>";
}
?>                               