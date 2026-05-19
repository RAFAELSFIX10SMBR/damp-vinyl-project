<?php
$conn = mysqli_connect("localhost","root","","vinyl");
$op = $_GET['op'];
if($op == "ambiloption"){
	$option = mysqli_query($conn,"SELECT id FROM disk");
	echo "<option>Pilih ID</option>\n";
	while($op = mysqli_fetch_array($option)){
		echo "<option>".$op['id']."</option>\n";
	}
}else if($op == "ambildata"){
	$id= $_GET['idvinyl'];
	$data = mysqli_query($conn,"SELECT * FROM disk WHERE id='$id'");
	$d = mysqli_fetch_array($data);
	echo $d['nama']."|".$d['artis']."|".$d['harga']."|".$d['gambar'];
}else if($op == "update"){
	$id = $_GET['id'];
	$nama = $_GET['nama'];
	$artis = $_GET['artis'];
	$harga = $_GET['harga'];
	$gambar = $_GET['gambar'];
	$update= mysqli_query($conn,"UPDATE disk
		SET nama='$nama',
		artis='$artis',
		harga='$harga',
		gambar='$gambar'
		WHERE id='$id'");
	if($update){
		echo "sukses";
	}else{
		echo "Gagal update data!";
	}
}else if($op == "delete"){
	$id = $_GET['id'];
	$del = mysqli_query($conn,"DELETE FROM disk WHERE id='$id'");
	if($del){
		echo "sukses";
	}else{
		echo "Error hapus data!";
	}
}else if($op == "tambah"){
	$idbaru = $_GET['idbaru'];
	$nama = $_GET['nama'];
	$artis = $_GET['artis'];
	$harga = $_GET['harga'];
	$gambar = $_GET['gambar'];
	$tambah = mysqli_query($conn,"INSERT INTO disk(id,nama,artis,harga,gambar)
		VALUES('$idbaru','$nama','$artis','$harga','$gambar')");
	if($tambah){
		echo "sukses";
	}else{
		echo "Gagal tambah data!";
	}
}
?>
