<?php
$conn = mysqli_connect("localhost","root","","vinyl");
$op = $_GET['op'];
if($op == "ambiloption"){
	$option = mysqli_query($conn,"SELECT iduser FROM user");
	echo "<option>Pilih ID</option>\n";
	while($op = mysqli_fetch_array($option)){
		echo "<option>".$op['iduser']."</option>\n";
	}
}else if($op == "ambildata"){
	$iduser = $_GET['iduser'];
	$data = mysqli_query($conn,"SELECT * FROM user WHERE iduser='$iduser'");
	$d = mysqli_fetch_array($data);
	echo $d['username']."|".$d['email']."|".$d['password']."|".$d['nohp']."|".$d['alamat'];
}else if($op == "update"){
	$iduser = $_GET['iduser'];
	$user = $_GET['user'];
	$email = $_GET['email'];
	$password = $_GET['password'];
	$nohp = $_GET['hp'];
	$alamat = $_GET['alamat'];
	$update= mysqli_query($conn,"UPDATE user
		SET username='$user',
		email='$email',
		password='$password',
		nohp='$nohp',
		alamat='$alamat'
		WHERE iduser='$iduser'");
	if($update){
		echo "sukses";
	}else{
		echo "Gagal update data!";
	}
}else if($op == "delete"){
	$iduser = $_GET['iduser'];
	$del = mysqli_query($conn,"DELETE FROM user WHERE iduser='$iduser'");
	if($del){
		echo "sukses";
	}else{
		echo "Error hapus data!";
	}
}else if($op == "tambah"){
	$idbaruuser = $_GET['idbaruuser'];
	$user = $_GET['user'];
	$email = $_GET['email'];
	$password = $_GET['password'];
	$nohp = $_GET['hp'];
	$alamat = $_GET['alamat'];
	$tambah = mysqli_query($conn,"INSERT INTO user(iduser,username,email,password,nohp,alamat)
		VALUES('$idbaruuser','$user','$email','$password','$nohp','$alamat')");
	if($tambah){
		echo "sukses";
	}else{
		echo "Gagal tambah data!";
	}
}
?>
